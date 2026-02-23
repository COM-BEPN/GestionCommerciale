<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactClient extends Model
{
        protected $fillable = [
        'nom',
        'telephone',
        'contact',
        'email',
        'poste',
        'adresse',
        'client_id',
        'user_id'
    ];

     public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
     public function client()
    {
        return $this->belongsTo(\App\Models\Client::class);
    }
}
