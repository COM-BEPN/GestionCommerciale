<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
     protected $fillable = [
        'nom',
        'adresse',
        'telephone',
        'email',
        'contact',
        'user_id',
        'entreprise_id',
    ];

     public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }  
      public function entreprise()
    {
         return $this->belongsTo(Entreprise::class);
    } 
}
