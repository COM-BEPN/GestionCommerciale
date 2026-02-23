<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use Illuminate\Database\Eloquent\Model;

class DistributionAgence extends Model
{
        protected $fillable = [
        'reference',
        'date_operation',
        'user_id',
        'agence_id',
        'is_valide',
        'validateur_id',
        'entreprise_id',
    ];

    public function agence()
    {
        return $this->belongsTo(Agence::class);
    }
      public function entreprise()
    {
         return $this->belongsTo(Entreprise::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function validateur()
    {
        return $this->belongsTo(User::class);
    }

    public function detailDistribution()
    {
        return $this->hasMany(DetailDistribution::class);
    }

        protected static function booted()
{


    static::created(function ($model) {
        $now = $model->created_at;

        $prefix = $now->format('y');
        $month  = $now->format('m');

        $suffix = str_pad($model->id, 4, '0', STR_PAD_LEFT);

        $model->updateQuietly([
            'reference' => "{$prefix}{$month}{$suffix}",
        ]);
    });
    
}




    public function validerDistribution(): void
    {
       // dd($this->entreprise_id);
        DB::transaction(function () {

            $this->load('detailDistribution');

            $articleIds = $this->detailDistribution->pluck('article_id')->unique();
            $articles = Article::whereIn('id', $articleIds)->lockForUpdate()->get()->keyBy('id');

            $stockAgences = StockAgence::whereIn('article_id', $articleIds)
                ->where('agence_id', $this->agence_id)
                ->lockForUpdate()
                ->get()
                ->keyBy(fn($sa) => $sa->article_id.'-'.$sa->agence_id);

            foreach ($this->detailDistribution as $detail) {
                $produit = $articles[$detail->article_id] ?? null;
                if (!$produit || $detail->quantite <= 0) continue;

                $produit->decrement('stock', $detail->quantite);

                $key = $detail->article_id.'-'.$this->agence_id;
                $stockAgence = $stockAgences[$key] ?? null;

                if ($stockAgence) {
                    $stockAgence->increment('stock', $detail->quantite);
                } else {
                    StockAgence::create([
                        'article_id' => $detail->article_id,
                        'agence_id' => $this->agence_id,
                        'stock' => $detail->quantite,
                        'stock_alerte' => 0,
                        'user_id' => $this->user_id,
                        'entreprise_id' => $this->entreprise_id,
                    ]);
                }
            }

            $this->update([
                'validateur_id' => Auth::id(),
                'is_valide' => true
            ]);
        });
    }



}
