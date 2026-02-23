<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class TransfertAgence extends Model
{
         protected $fillable = [
        'entreprise_id',
        'reference',
        'statut',
        'date_operation',
        'agence_id',
        'agence_reception_id',
        'date_reception',
        'user_reception_id',
        'user_id',
        'etat',
    ];

       public function detailTransfertAgence()
    {
        return $this->hasMany(\App\Models\DetailTransfertAgence::class);
    } 
       public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    } 
       public function userReception()
    {
        return $this->belongsTo(\App\Models\User::class);
    } 
       public function entreprise()
    {
        return $this->belongsTo(\App\Models\Entreprise::class);
    } 
       public function agence()
    {
        return $this->belongsTo(\App\Models\Agence::class);
    } 
       public function agenceReception()
    {
        return $this->belongsTo(\App\Models\Agence::class, 'agence_reception_id');
    } 


            protected static function booted()
{


    static::created(function ($model) {
        $now = $model->created_at;

        $prefix = $now->format('y');
        $month  = $now->format('m');

        $suffix = str_pad($model->id, 3, '0', STR_PAD_LEFT);

        $model->updateQuietly([
            'reference' => "{$prefix}{$month}{$suffix}",
        ]);
    });
    
}

 

}
