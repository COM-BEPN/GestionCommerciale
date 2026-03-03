<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Agence extends Model
{
        protected $fillable = [
        'numero',
        'nom',
        'adresse',
        'telephone',
        'contact',
        'email',
        'logo',
        'pied_page',
        'status',
        'user_id',
        'entreprise_id',
        'ville',
    ];

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }
     public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
    public function proformas()
    {
        return $this->hasMany(Proformas::class);
    }
    public function vente()
    {
        return $this->hasMany(Vente::class);
    }
    public function stockAgence()
    {
        return $this->hasMany(StockAgence::class);
    }
    public function distribution()
    {
        return $this->hasMany(DistributionAgence::class);
    }
    public function versement()
    {
        return $this->hasMany(Versement::class);
    }

    protected static function booted()
{
     static::creating(function ($model) {
            $model->user_id = Auth::id();
        });

    static::created(function ($model) {
        //  $model->user_id = Auth::id();
         
        $model->numero = str_pad($model->id, 2, '0', STR_PAD_LEFT);
        $model->saveQuietly(); // évite de redéclencher les events
    });
}



}
