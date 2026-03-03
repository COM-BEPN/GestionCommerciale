<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class CategorieArticle extends Model
{
     protected $fillable = [
        'type_categorie',
        'nom_categorie',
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
