<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class Inventaire extends Model
{
     protected $fillable = [
        'reference',
        'date_operation',
        'statut',
        'agence_id',
        'entreprise_id',
        'user_id'
    ];

       public function detailInventaire()
    {
        return $this->hasMany(\App\Models\DetailInventaire::class);
    } 
       public function agence()
    {
        return $this->belongsTo(\App\Models\Agence::class);
    } 
       public function entreprise()
    {
        return $this->belongsTo(\App\Models\Entreprise::class);
    } 
       public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    } 


        protected static function booted()
{


    static::created(function ($model) {
        $now = $model->created_at;

        $prefix = $now->format('y');
        $month  = $now->format('m');

        $suffix = str_pad($model->id, 2, '0', STR_PAD_LEFT);

        $model->updateQuietly([
            'reference' => "I{$prefix}{$month}{$suffix}",
        ]);


        DB::transaction(function () use ($model) {

                $stocks = StockAgence::where('agence_id', $model->agence_id)->get();
                    //dd( $stocks);
                $details = [];

                foreach ($stocks as $stock) {
                    $stockTheorique = $stock->stock ?? 0;
                    $details[] = [
                        'inventaire_id'     => $model->id,
                        'article_id'        => $stock->article_id,
                        'stock_theorique'   => $stockTheorique,
                        'stock_physique' => 0,
                        'ecart'             => -1 * $stockTheorique,
                        'etat'              => 0,
                        'created_at'        => now(),
                        'updated_at'        => now(),
                    ];
                }

                DetailInventaire::insert($details); // 1 seule requête SQL


            });


    });

    

  static::deleting(function ($model) {
            $model->detailInventaire()->delete();
        });

}

}
