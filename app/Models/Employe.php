<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    protected $fillable = [
        'nom',
        'prenom',
        'contact',
        'email',
        'adresse',
        'poste',
        'date_embauche',
        'user_id',
        'agence_id',
        'entreprise_id',
    ];

   
    public function agence()
    {
        return $this->belongsTo(Agence::class);
    }
      public function entreprise()
    {
         return $this->belongsTo(Entreprise::class);
    }
   
    public function user()
    {
        return $this->hasOne(User::class);
    }

}
