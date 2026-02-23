<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GestionOpportunite extends Model
{
        protected $fillable = [
        'designation',
        'revenu',
        'probabilite',
        'priorite',
        'statut',
        'etat',
        'lieu',
        'date_visite',
        'date_fermeture',
        'detail',
        'client_id',
        'employe_id',
        'entreprise_id',
        'user_id',
        'contact_client_id',
    ];

       public function client()
    {
        return $this->belongsTo(\App\Models\Client::class);
    } 
       public function contactClient()
    {
        return $this->belongsTo(\App\Models\ContactClient::class);
    } 
       public function suivieOpportunite()
    {
        return $this->hasMany(\App\Models\SuivieOpportunite::class);
    } 
       public function employe()
    {
        return $this->belongsTo(\App\Models\Employe::class);
    } 
       public function entreprise()
    {
        return $this->belongsTo(\App\Models\Entreprise::class);
    } 
       public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    } 
}
