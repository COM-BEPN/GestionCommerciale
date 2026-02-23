<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
        protected $fillable = [
        'nom',
        'telephone',
        'email',
        'adresse',
        'ville',
        'user_id',
        'entreprise_id',
        'code_client',
        'numero_fiscale',
        'type_client_id',
        'condition_commerciale_id',
    ];

   public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }  
   public function typeClient()
    {
        return $this->belongsTo(\App\Models\TypeClient::class);
    }  
   public function conditionCommerciale()
    {
        return $this->belongsTo(\App\Models\ConditionCommerciale::class);
    }  
      public function entreprise()
    {
         return $this->belongsTo(Entreprise::class);
    } 
protected static function booted()
{
    static::created(function ($model) {
        $model->code_client = str_pad($model->id, 6, '0', STR_PAD_LEFT);
        $model->saveQuietly(); // évite de redéclencher les events
    });
}


}
