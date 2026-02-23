<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
    
}
