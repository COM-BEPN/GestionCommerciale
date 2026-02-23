<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

use Illuminate\Database\Eloquent\Model;

class DetailApprovisionnement extends Model
{
        protected $fillable = [
        'approvisionnement_id',
        'article_id',
        'quantite',
        'prix_unitaire',
        'total',
    ];

    public function approvisionnement()
    {
        return $this->belongsTo(Approvisionnement::class);
    }
    public function article()
    {
        return $this->belongsTo(Article::class);
    }

            protected static function booted()
{

static::created(function ($model) {
    DB::transaction(function () use ($model) {

        $approvisionnement = $model->approvisionnement()->first();
        if (! $approvisionnement) {
            return;
        }
                        ///lockForUpdate() pose un verrou exclusif sur les lignes lues pendant toute la transaction.
        $bonCommande = BonCommande::lockForUpdate()->find($approvisionnement->bon_commande_id);
        if (! $bonCommande) {
            return;
        }

        $detail = DetailBonCommande::lockForUpdate()
            ->where('bon_commande_id', $bonCommande->id)
            ->where('article_id', $model->article_id)
            ->first();

        if (! $detail) {
            return;
        }

        $quantiteCommandee = $detail->quantite;
        $quantiteExistante = $detail->quantite_approvisionnee ?? 0;
        $quantiteAjoutee   = min(
            $model->quantite,
            max(0, $quantiteCommandee - $quantiteExistante)
        );

        $nouvelleQuantite = $quantiteExistante + $quantiteAjoutee;

        $detail->update([
            'quantite_approvisionnee' => $nouvelleQuantite,
            'is_approvisionne'        => $nouvelleQuantite >= $quantiteCommandee,
        ]);

        if ($detail->article?->stockable) {
            $detail->article->increment('stock', $quantiteAjoutee);
        }

        $toutesApprovisionnees = DetailBonCommande::where('bon_commande_id', $bonCommande->id)
            ->where('is_approvisionne', false)
            ->doesntExist();

        $bonCommande->update([
            'statut' => $toutesApprovisionnees
                ? 'Approvisionné'
                : 'Partiellement Approvisionné',
        ]);
    });
});


static::updating(function ($model) {

        // On ne traite que si la quantité change
        if (! $model->isDirty('quantite')) {
            return;
        }

        DB::transaction(function () use ($model) {

            // Recharge l'ancienne valeur depuis la DB
            $originalQuantite = $model->getOriginal('quantite');

            $approvisionnement = $model->approvisionnement()->first();
            if (! $approvisionnement) {
                return;
            }

            $bonCommande = BonCommande::lockForUpdate()
                ->find($approvisionnement->bon_commande_id);

            if (! $bonCommande) {
                return;
            }

            $detail = DetailBonCommande::lockForUpdate()
                ->where('bon_commande_id', $bonCommande->id)
                ->where('article_id', $model->article_id)
                ->first();

            if (! $detail) {
                return;
            }

            $quantiteCommandee = $detail->quantite;
            $quantiteExistante = $detail->quantite_approvisionnee ?? 0;

            //différence réelle
            $delta = $model->quantite - $originalQuantite;

            // Clamp pour éviter dépassement ou négatif
            $delta = max(
                -$quantiteExistante,
                min($delta, $quantiteCommandee - $quantiteExistante)
            );

            $nouvelleQuantite = $quantiteExistante + $delta;

            $detail->update([
                'quantite_approvisionnee' => $nouvelleQuantite,
                'is_approvisionne'        => $nouvelleQuantite >= $quantiteCommandee,
            ]);

            if ($detail->article?->stockable) {
                $detail->article->increment('stock', $delta);
            }

            $toutesApprovisionnees = DetailBonCommande::where('bon_commande_id', $bonCommande->id)
                ->where('is_approvisionne', false)
                ->doesntExist();

            $bonCommande->update([
                'statut' => $toutesApprovisionnees
                    ? 'Approvisionné'
                    : 'Partiellement Approvisionné',
            ]);
        });
    });

    // static::deleting(function ($model) {

    //     DB::transaction(function () use ($model) {

    //         $approvisionnement = $model->approvisionnement()->first();
    //         if (! $approvisionnement) {
    //             return;
    //         }

    //         $bonCommande = BonCommande::lockForUpdate()
    //             ->find($approvisionnement->bon_commande_id);

    //         if (! $bonCommande) {
    //             return;
    //         }

    //         $detail = DetailBonCommande::lockForUpdate()
    //             ->where('bon_commande_id', $bonCommande->id)
    //             ->where('article_id', $model->article_id)
    //             ->first();

    //         if (! $detail) {
    //             return;
    //         }

    //         $quantiteSupprimee = $model->quantite;

    //         // Sécurité : ne jamais descendre sous zéro
    //         $quantiteSupprimee = min(
    //             $quantiteSupprimee,
    //             $detail->quantite_approvisionnee ?? 0
    //         );

    //         $nouvelleQuantite = max(
    //             0,
    //             ($detail->quantite_approvisionnee ?? 0) - $quantiteSupprimee
    //         );

    //         $detail->update([
    //             'quantite_approvisionnee' => $nouvelleQuantite,
    //             'is_approvisionne'        => $nouvelleQuantite >= $detail->quantite,
    //         ]);

    //         if ($detail->article?->stockable) {
    //             $detail->article->decrement('stock', $quantiteSupprimee);
    //         }

    //         $toutesApprovisionnees = DetailBonCommande::where('bon_commande_id', $bonCommande->id)
    //             ->where('is_approvisionne', false)
    //             ->doesntExist();

    //         $bonCommande->update([
    //             'statut' => $toutesApprovisionnees
    //                 ? 'Approvisionné'
    //                 : ($nouvelleQuantite > 0
    //                     ? 'Partiellement Approvisionné'
    //                     : 'En attente'),
    //         ]);
    //     });
    // });





}



}
