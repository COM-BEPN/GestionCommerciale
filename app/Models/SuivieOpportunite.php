<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuivieOpportunite extends Model
{
        protected $fillable = [
        'action',
        'detail',
        'date_action',
        'gestion_opportunite_id',
        'employe_id',
        'user_id',
        'contact_client_id',
    ];

       public function employe()
    {
        return $this->belongsTo(\App\Models\Employe::class);
    } 
       public function contactClient()
    {
        return $this->belongsTo(\App\Models\ContactClient::class);
    } 
       public function gestionOpportunite()
    {
        return $this->belongsTo(\App\Models\GestionOpportunite::class);
    } 
       public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    } 
}
