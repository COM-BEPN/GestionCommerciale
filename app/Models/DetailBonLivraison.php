<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailBonLivraison extends Model
{
        protected $fillable = [
        'bon_livraison_id',
        'article_id',
        'quantite',
        'qte_livre',
    ];

    public function bonLivraison()
    {
        return $this->belongsTo(BonLivraison::class);
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    
}
