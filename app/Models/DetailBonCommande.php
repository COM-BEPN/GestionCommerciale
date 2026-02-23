<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailBonCommande extends Model
{
        protected $fillable = [
        'bon_commande_id',
        'article_id',
        'quantite',
        'qte_recu',
        'prix_unitaire',
        'total',
        'is_approvisionne',
        'quantite_approvisionnee',
    ];

    public function bonCommande()
    {
        return $this->belongsTo(BonCommande::class);
    }
    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}
