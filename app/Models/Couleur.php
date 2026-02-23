<?php

namespace App\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class Couleur extends Model
{
      protected $fillable = [
        'nom',
        'user_id'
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
