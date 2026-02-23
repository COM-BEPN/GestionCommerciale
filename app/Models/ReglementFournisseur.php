<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class ReglementFournisseur extends Model
{
        protected $fillable = [
        'reference',
        'montant',
        'monyen_paiement',
        'detail',
        'date_operation',
        'bon_commande_id',
        'fournisseur_id',
        'entreprise_id',
        'user_id'
    ];

       public function bonCommande()
    {
        return $this->belongsTo(\App\Models\bonCommande::class);
    } 
       public function fournisseur()
    {
        return $this->belongsTo(\App\Models\Fournisseur::class);
    } 
       public function entreprise()
    {
        return $this->belongsTo(\App\Models\Entreprise::class);
    } 
       public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }


            protected static function booted()
{


    static::created(function ($model) {
        $now = $model->created_at;

        $prefix = $now->format('y');
        $month  = $now->format('m');

        $suffix = str_pad($model->id, 4, '0', STR_PAD_LEFT);

        $model->updateQuietly([
            'reference' => "RF{$prefix}{$month}{$suffix}",
        ]);

       
    });


static::created(function ($model) {
    DB::transaction(function () use ($model) {
        $cmmd = bonCommande::find($model->bon_commande_id);
        if ($cmmd) {
            $cmmd->decrement('solde', $model->montant);
            $cmmd->increment('avance', $model->montant);
        }
    });
});

static::updating(function ($model) {
    DB::transaction(function () use ($model) {
        $cmmd = bonCommande::find($model->bon_commande_id);
        if ($cmmd) {
            $diff = $model->montant - $model->getOriginal('montant');
            if ($diff > 0) {
                $cmmd->decrement('solde', $diff);
                $cmmd->increment('avance', $diff);
            } elseif ($diff < 0) {
                $cmmd->increment('solde', abs($diff));
                $cmmd->decrement('avance', abs($diff));
            }
        }
    });
});

static::deleted(function ($model) {
    DB::transaction(function () use ($model) {
        $cmmd = bonCommande::find($model->bon_commande_id);
        if ($cmmd) {
            $cmmd->increment('solde', $model->montant);
            $cmmd->decrement('avance', $model->montant);
        }
    });
});


}
}
