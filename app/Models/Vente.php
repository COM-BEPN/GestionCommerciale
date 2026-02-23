<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

use function Symfony\Component\Clock\now;

class Vente extends Model
{
        protected $fillable = [
        'reference',
        'client_id',
        'agence_id',
        'montant_brut',
        'remise',
        'montant_hors_taxe',
        'tva',
        'montant_ttc',
        'avance',
        'solde',
        'statut',
        'cloture',
        'avoir',
        'code_avoir',
        'date_vente',
        'user_id',
        'entreprise_id',
        'bon_livraison',
    ];

    public function detailVentes()
    {
        return $this->hasMany(DetailVente::class);
    }
    public function versements()
    {
        return $this->hasMany(Versement::class);
    }
    // public function retourVente()
    // {
    //     return $this->hasMany(RetourVente::class);
    // }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function agence()
    {
        return $this->belongsTo(Agence::class);
    }
      public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

      public function entreprise()
    {
         return $this->belongsTo(Entreprise::class);
    }
    
    protected static function booted()
{


    static::created(function ($model) {
        $now = $model->created_at;

        $prefix = $now->format('y');
        $month  = $now->format('m');

        $suffix = str_pad($model->id, 5, '0', STR_PAD_LEFT);

        $model->updateQuietly([
            'reference' => "F{$prefix}{$month}{$suffix}",
        ]);

    });

  static::saving(function ($model) {
    $model->statut = $model->solde <= 0 ? 'SOLDEE' : 'PAS SOLDEE';
      });



    static::deleting(function ($vente) {

        DB::transaction(function () use ($vente) {

            // Charger relations
            $vente->load(['detailVentes', 'versements']);

            
            $articleIds = $vente->detailVentes->pluck('article_id')->unique();
            $agenceId   = $vente->agence_id;

            $stocks = StockAgence::whereIn('article_id', $articleIds)
                ->where('agence_id', $agenceId)
                ->lockForUpdate()
                ->get()
                ->keyBy('article_id');

            $articles = Article::whereIn('id', $articleIds)
                ->get()
                ->keyBy('id');

            foreach ($vente->detailVentes as $detail) {
                $stock   = $stocks[$detail->article_id] ?? null;
                $article = $articles[$detail->article_id] ?? null;

                if ($stock && $article && $article->stockable) {
                    $stock->increment('stock', $detail->quantite);
                }
            }

         
            foreach ($vente->versements as $versement) {
                $caisse = Caisse::lockForUpdate()->find($versement->caisse_id);
                if ($caisse) {
                    $caisse->decrement('montant', $versement->montant);
                }
            }

           
            $vente->versements()->delete();
            $vente->detailVentes()->delete();
        });
    });
    
    
    }


    public function creationBonLivraison(?int $userId = null): void
{

  if ($this->bon_livraison === 1) {
        return;
    }


    DB::transaction(function () use ($userId) {

        $this->load('detailVentes');
        $details = $this->detailVentes;
            //dd($details);
     
        $vente = BonLivraison::create([
                    'vente_id' => $this->id,
                    'agence_id' => $this->agence_id,
                    'entreprise_id' => $this->entreprise_id,
                    'client_id' => $this->client_id,
                    'date_livraison' => now(),
                    'statut' => 'EN_ATTENTE',
                    'user_id' => $userId,
                ]);

        foreach ($details as $detail) {
            DetailBonLivraison::create([
                    'article_id' => $detail->article_id,
                    'quantite' => $detail->quantite,
                    // 'qte_livre' => $detail->quantite,
                    'bon_livraison_id' => $vente->id,
                ]);
           
        }

        $this->update(['bon_livraison' => 1]);
    });

    
}




      
}
