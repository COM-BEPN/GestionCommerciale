<?php

namespace App\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class DetailInventaire extends Model
{
     protected $fillable = [
        'inventaire_id',
        'article_id',
        'stock_theorique',
        'stock_physique',
        'ecart',
        'etat',
    ];

       public function inventaire()
    {
        return $this->belongsTo(\App\Models\Inventaire::class);
    } 
       public function article()
    {
        return $this->belongsTo(\App\Models\Article::class);
    } 


    public static function getEloquentQuery(): Builder
        {
            $query = parent::getEloquentQuery();

            if ($inventaireId = request()->query('inventaire_id')) {
                $query->where('inventaire_id', $inventaireId);
            }

            return $query;
        }


    protected static function booted()
{

   static::creating(function ($model) {

        $exists = self::where('article_id', $model->article_id)
            ->where('inventaire_id', $model->inventaire_id)
            // ->where('agence_id', $model->inventaire->agence_id)
            ->exists();

        if ($exists) {
            throw new \Exception('Ce détail d\'inventaire existe déjà.');
            
        }

        // Initialisation des valeurs
        $model->etat = 1;
        $model->stock_theorique = 0;
        $model->ecart = $model->stock_physique;


    });


    static::saving(function ($model) {

    // Calcul écart
    $model->ecart = ($model->stock_physique ?? 0)
                     - ($model->stock_theorique ?? 0);
    $model->etat = 1;

    // Mise à jour ou création stock agence



    //    $check = StockAgence::where('article_id',$model->article_id)
    //                         ->where('agence_id',$model->agence_id)
    //                         ->first();
    //     if($check ==null)
    //         {
    //               StockAgence::create([
    //                     'article_id' => $model->article_id,
    //                     'agence_id' => $model->agence_id,
    //                     'stock' => $model->quantite_physique,
    //                     'stock_alerte' => 0,
    //                     'user_id' => $model->user_id,
    //                     'entreprise_id' => $model->entreprise_id,
    //                 ]);
    //         }
    });

    static::saved(function ($model) {

       // dd('agence',$model->inventaire->agence_id);
        StockAgence::firstOrCreate(
            [
                'article_id' => $model->article_id,
                'agence_id' => $model->inventaire->agence_id,
            ],
            [
                'stock' => $model->stock_physique,
                'stock_alerte' => 0,
                'user_id' => Auth::user()->employe->agence_id,
                'entreprise_id' => $model->inventaire->entreprise_id,
            ]
        );

    });
}


}
