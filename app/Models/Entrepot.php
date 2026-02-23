<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entrepot extends Model
{
     protected $fillable = [
        'nom',
        'taille',
        'entreprise_id',
        'user_id'
    ];

       public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    } 
       public function entreprise()
    {
        return $this->belongsTo(\App\Models\Entreprise::class);
    } 
}
