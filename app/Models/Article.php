<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
        protected $fillable = [
        'nom',
        'reference',
        'description',
        'prix_achat',
        'prix_vente',
        'stock_minimum',
        'stock',
        'unite',
        'stockable',
        'user_id',
        'categorie_article_id',
        'couleur_id',
        'taille_id',
        'marque_id',
        'image',
        'archived',
        'type',
        'entrepot_id',
        'entreprise_id',
    ];

    public function categorieArticle()
    {
        return $this->belongsTo(CategorieArticle::class);
    }
    public function entrepot()
    {
        return $this->belongsTo(Entrepot::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }  
      public function entreprise()
    {
         return $this->belongsTo(Entreprise::class);
    } 

        public function marque()
    {
        return $this->belongsTo(Marque::class);
    }
    public function taille()
    {
        return $this->belongsTo(Taille::class);
    }
    public function couleur()
    {
        return $this->belongsTo(Couleur::class);
    }


         protected static function booted()
    {
        // static::creating(function ($model) {
        //     $now = \Carbon\Carbon::now();
        //     $prefix = $now->format('ym');

        //     do {
        //         $suffix = str_pad(random_int(1, 99999), 5, '0', STR_PAD_LEFT);
        //         $numero = "{$prefix}{$suffix}";
        //     } while (self::where('reference', $numero)->exists());

        //     $model->reference = $numero;
        // });

        static::created(function ($model) {
            $now = $model->created_at;
            $prefix = $now->format('ym');

        $model->reference = $prefix.str_pad($model->id, 5, '0', STR_PAD_LEFT);
        $model->saveQuietly(); // évite de redéclencher les events
    });

}



}
