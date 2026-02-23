<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BonLivraison extends Model
{
       protected $fillable = [
        'reference',
        'vente_id',
        'client_id',
        'date_livraison',
        'statut',
        'user_id',
        'agence_id',
        'entreprise_id',
    ];

        public function vente()
    {
        return $this->belongsTo(Vente::class);
    }
        public function client()
    {
        return $this->belongsTo(Client::class);
    }
        public function agence()
    {
        return $this->belongsTo(Agence::class);
    }
        public function user()
    {
        return $this->belongsTo(User::class);
    }
        public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }

    public function detailsBonLivraison()
    {
        return $this->hasMany(DetailBonLivraison::class);
    }

        protected static function booted()
{


    static::created(function ($model) {
        $now = $model->created_at;

        $prefix = $now->format('y');
        $month  = $now->format('m');

        $suffix = str_pad($model->id, 5, '0', STR_PAD_LEFT);

        $model->updateQuietly([
            'reference' => "BL{$prefix}{$month}{$suffix}",
        ]);

    });


static::saved(function ($detail) {
        $detail->refreshStatut();
    });
  static::deleted(function ($detail) {
        $detail->refreshStatut();
    });


}

public function refreshStatut(): void
{
    $this->load('detailsBonLivraison');

    if ($this->detailsBonLivraison->isEmpty()) {
        $this->updateQuietly(['statut' => 'EN_ATTENTE']);
        return;
    }

    $toutLivre = $this->detailsBonLivraison->every(
        fn ($d) => $d->qte_livre >= $d->quantite
    );

    $this->updateQuietly([
        'statut' => $toutLivre ? 'LIVRE' : 'LIVRE PARTIEL',
    ]);
}




}
