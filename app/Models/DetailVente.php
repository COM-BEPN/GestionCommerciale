<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class DetailVente extends Model
{
       protected $fillable = [
        'vente_id',
        'type',
        'article_id',
        'service_id',
        'quantite',
        'prix_unitaire',
        'montant',
    ];
    public function vente()
    {
        return $this->belongsTo(Vente::class, 'vente_id');
    }

    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id');
    }
    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }


    
    protected static function booted()
{
    static::creating(function ($detail) {
        // On récupère automatiquement l'agence du devis parent
       // dd($detail->agence_id);
        if ( $detail->vente) {
            $agence_id = $detail->vente->agence_id;
        }

         $article = Article::find($detail->article_id);
        if (!$article || !$article->stockable) {
            return; // rien à faire si non stockable
        }
          DB::transaction(function () use ( $agence_id, $detail, $article) {

         $stockAgence = StockAgence::where('article_id', $detail->article_id)
            ->where('agence_id',  $agence_id)
            ->lockForUpdate()
            ->first();

       if (!$stockAgence) {
            throw new \Exception("Stock introuvable pour l'article {$article->nom} dans l'agence.");
        }

        // Vérifier que la quantité est disponible
        if ($stockAgence->stock < $detail->quantite) {
            throw new \Exception("Stock insuffisant pour l'article {$article->nom} (reste: {$stockAgence->stock})");
        }

        //Décrémenter le stock en toute sécurité
        $stockAgence->decrement('stock', $detail->quantite);

    });
    });


        static::updating(function ($detail) {
           // dd($detail);
            $article = Article::find($detail->article_id);
        if (!$article || !$article->stockable) {
            return;
        }

        DB::transaction(function () use ($detail, $article) {

            $stockAgence = StockAgence::where('article_id', $detail->article_id)
                ->where('agence_id', $detail->vente->agence_id)
                ->lockForUpdate()
                ->first();

            if (!$stockAgence) {
                throw new \Exception("Stock introuvable pour l'article {$article->nom} dans l'agence.");
            }

            // Calculer la différence entre l'ancienne et la nouvelle quantité
            $ancienneQuantite = $detail->getOriginal('quantite');
            $nouvelleQuantite = $detail->quantite;

            $diff = $nouvelleQuantite - $ancienneQuantite;

            if ($diff > 0) {
                // On augmente la quantité vérifier stock disponible
                if ($stockAgence->stock < $diff) {
                    throw new \Exception("Stock insuffisant pour l'article {$article->nom} (reste: {$stockAgence->stock})");
                }
                $stockAgence->decrement('stock', $diff);
            } elseif ($diff < 0) {
                // On réduit la quantité remettre du stock
                $stockAgence->increment('stock', abs($diff));
            }
        });

        });
}




}
