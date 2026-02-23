<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class Approvisionnement extends Model
{
        protected $fillable = [
        'reference',
        'bon_commande_id',
        'date_operation',
        'user_id',
        'entreprise_id',
    ];

    public function bonCommande()
    {
        return $this->belongsTo(BonCommande::class);
    }
     
      public function entreprise()
    {
         return $this->belongsTo(Entreprise::class);
    } 

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function detailApprovisionnement()
    {
        return $this->hasMany(DetailApprovisionnement::class);
    }

        protected static function booted()
{


    static::created(function ($model) {
        $now = $model->created_at;

        $prefix = $now->format('y');
        $month  = $now->format('m');

        $suffix = str_pad($model->id, 5, '0', STR_PAD_LEFT);

        $model->updateQuietly([
            'reference' => "{$prefix}{$month}{$suffix}",
        ]);
    });

    
static::deleting(function ($model) {

    DB::transaction(function () use ($model) {

        foreach ($model->detailApprovisionnement as $detail) {

            $ligne = DetailBonCommande::lockForUpdate()
                ->where('bon_commande_id', $model->bon_commande_id)
                ->where('article_id', $detail->article_id)
                ->first();

            if (! $ligne) {
                continue;
            }

            $article = Article::lockForUpdate()->find($detail->article_id);

            $quantiteExistante = $ligne->quantite_approvisionnee ?? 0;
            $quantiteRetiree   = min($detail->quantite, $quantiteExistante);

            $nouvelleQuantite = $quantiteExistante - $quantiteRetiree;

            $ligne->update([
                'quantite_approvisionnee' => $nouvelleQuantite,
                'is_approvisionne'        => $nouvelleQuantite >= $ligne->quantite,
            ]);

            if ($article && $article->stockable) {
                $article->decrement('stock', $quantiteRetiree);
            }
        }

        $resteApprovisionne = DetailBonCommande::where('bon_commande_id', $model->bon_commande_id)
            ->where('is_approvisionne', false)
            ->exists();

        $bonCommande = BonCommande::lockForUpdate()->find($model->bon_commande_id);

        if ($bonCommande) {
            $bonCommande->update([
                'statut' => $resteApprovisionne
                    ? 'Partiellement Approvisionné'
                    : 'En attente',
            ]);
        }

        $model->detailApprovisionnement()->delete();

    });
});


}
}
