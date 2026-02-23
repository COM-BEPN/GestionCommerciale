<?php

namespace App\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
 use Illuminate\Support\Facades\DB;

class Proformas extends Model
{
     protected $fillable = [
        'reference',
        'client_id',
        'montant_brut',
        'remise',
        'montant_hors_taxe',
        'tva',
        'montant_ttc',
        'statut',
        'cloture',
        'date_proformas',
        'vente_id',
        'agence_id',
        'user_id',
        'entreprise_id',
    ];

    public function detailProformas()
    {
        
        return $this->hasMany(DetailProformas::class, 'proforma_id');
    }
 

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
    public function agence()
    {
        return $this->belongsTo(Agence::class, 'agence_id');
    }
    public function vente()
    {
        return $this->belongsTo(Vente::class, 'vente_id');
    }

      public function entreprise()
    {
         return $this->belongsTo(Entreprise::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


        protected static function booted()
{


    static::created(function ($model) {
        $now = $model->created_at;

        $prefix = $now->format('y');
        $month  = $now->format('m');

        $suffix = str_pad($model->id, 5, '0', STR_PAD_LEFT);

        $model->updateQuietly([
            'reference' => "D{$prefix}{$month}{$suffix}",
        ]);
    });
    

        static::deleting(function ($proformas) {
            $proformas->detailProformas()->delete();
        });
    }


   

public function transformerEnFacture(?int $userId = null): void
{
    if ($this->statut === 'FACTURE') {
        return;
    }

    DB::transaction(function () use ($userId) {

        $this->load('detailProformas');
        $details = $this->detailProformas;

        $articleIds = $details->pluck('article_id')->unique();

        $articles = Article::whereIn('id', $articleIds)
                            ->get()
                            ->keyBy('id');

        $stocks = StockAgence::whereIn('article_id', $articleIds)
                            ->where('agence_id', $this->agence_id)
                            ->lockForUpdate()
                            ->get()
                            ->keyBy('article_id');

        foreach ($details as $detail) {
            $article = $articles[$detail->article_id] ?? null;

            if (! $article || ! $article->stockable) {
                continue;
            }

            $stock = $stocks[$detail->article_id] ?? null;

            if (! $stock || $stock->stock < $detail->quantite) {
                throw new \DomainException(
                    "Stock insuffisant pour l'article {$article->nom}"
                );
            }
        }

        $vente = Vente::create([
                    'client_id' => $this->client_id,
                    'agence_id' => $this->agence_id,
                    'entreprise_id' => $this->entreprise_id,
                    'montant_brut' => $this->montant_brut,
                    'remise' => $this->remise,
                    'montant_hors_taxe' => $this->montant_hors_taxe,
                    'tva' => $this->tva,
                    'montant_ttc' => $this->montant_ttc,
                    'solde' => $this->montant_ttc,
                    'date_vente' => $this->date_proformas,
                    'statut' => 'PAS SOLDEE',
                    'user_id' => $userId,
                ]);

        foreach ($details as $detail) {
            DetailVente::create([
                    'article_id' => $detail->article_id,
                    'quantite' => $detail->quantite,
                    'prix_unitaire' => $detail->prix_unitaire,
                    'montant' => $detail->montant,
                    'vente_id' => $vente->id,
                ]);

            $article = $articles[$detail->article_id] ?? null;

            if ($article && $article->stockable) {
                $stocks[$detail->article_id]->decrement('stock', $detail->quantite);
            }
        }

        $this->update([
            'statut' => 'FACTURE',
            'vente_id' => $vente->id,
        ]);
    });
}






}
