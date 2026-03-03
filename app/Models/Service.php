<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Service extends Model
{
    protected $fillable = [
        'designation',
        'prix',
        'Detail',
        'type_service_id',
        'entreprise_id',
        'user_id'
    ];

       public function type_service()
    {
        return $this->belongsTo(\App\Models\TypeService::class);
    } 
       public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    } 
       public function entreprise()
    {
        return $this->belongsTo(\App\Models\Entreprise::class);
    } 

    protected static function booted()
    {
        static::creating(function ($model) {
            $model->user_id = Auth::id();
        });
    }
}
