<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class bonCommande extends Model
{
   protected $fillable = [
        'reference',
        'fournisseur_id',
        'date_commande',
        'total_brut',
        'remise',
        'total_hors_taxes',
        'tva',
        'total_ttc',
        'avance',
        'solde',
        'remarques',
        'statut',
        'valider',
        'receptionner',
        'user_id',
        'entreprise_id',
        'user_receptionner',
        'user_valider',
    ];

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function detailBonCommande()
    {
        return $this->hasMany(DetailBonCommande::class);
    }

   
    public function user()
    {
        return $this->belongsTo(User::class);
    }
      public function entreprise()
    {
         return $this->belongsTo(Entreprise::class);
    }

        protected static function booted()
{


    static::created(function ($model) {
        $now = $model->created_at;

        $prefix = $now->format('y');
        $month  = $now->format('m');

        $suffix = str_pad($model->id, 5, '0', STR_PAD_LEFT);

        $model->updateQuietly([
            'reference' => "BC{$prefix}{$month}{$suffix}",
        ]);
    });
    

        static::deleting(function ($bonCommande) {
            $bonCommande->details()->delete();
        });
    }

}
