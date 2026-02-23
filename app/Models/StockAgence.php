<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockAgence extends Model
{
        protected $fillable = [
        'stock_alerte',
        'stock',
        'article_id',
        'agence_id',
        'user_id',
        'entreprise_id',
    ];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }
    public function agence()
    {
        return $this->belongsTo(Agence::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
      public function entreprise()
    {
         return $this->belongsTo(Entreprise::class);
    }
}
