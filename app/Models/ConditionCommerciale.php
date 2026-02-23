<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConditionCommerciale extends Model
{
      protected $fillable = [
        'designation',
        'detail',
        'user_id'
    ];

       public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
