<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Entreprise extends Model
{
    protected $fillable = [
        'nom',
        'adresse',
        'telephone',
        'contact',
        'email',
        'site_web',
        'logo',
        'pied_page',
        'status',
        'user_id',
        'ville',
    ];

       public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    } 

    protected static function booted()
    {
        static::creating(function ($model) {
            $model->user_id = Auth::id();
        });
    }
}
