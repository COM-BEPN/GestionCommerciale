<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class Versement extends Model
{
    protected $fillable = [
        'reference',
        'vente_id',
        'agence_id',
        'caisse_id',
        'montant',
        'mode_paiement',
        'detail',
        'cloture',
        'user_id',
        'entreprise_id',
    ];

    public function vente()
    {
        return $this->belongsTo(Vente::class, 'vente_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function caisse()
    {
        return $this->belongsTo(Caisse::class);
    }

    public function agence()
    {
        return $this->belongsTo(Agence::class, 'agence_id');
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

        $suffix = str_pad($model->id, 6, '0', STR_PAD_LEFT);

        $model->updateQuietly([
            'reference' => "V{$prefix}{$month}{$suffix}",
        ]);

       
    });

    static::creating(function ($model) {
            if ($model->montant <= 0) {
                throw new \DomainException("Le montant du versement doit être supérieur à 0.");
            }

                DB::transaction(function () use ($model) {
                    $caisse = Caisse::lockForUpdate()->find($model->caisse_id);

                    if (! $caisse) {
                        throw new \DomainException("Caisse introuvable pour l'ID {$model->caisse_id}");
                    }

                    $caisse->increment('montant', $model->montant);
                });
});

    
}

}
