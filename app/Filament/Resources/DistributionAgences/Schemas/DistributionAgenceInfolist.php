<?php

namespace App\Filament\Resources\DistributionAgences\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;

class DistributionAgenceInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('reference')->label('Référence'),
                TextEntry::make('date_operation')->label('Date d\'opération'),
                TextEntry::make('user.name')->label('Utilisateur'),
                TextEntry::make('agence.nom')->label('Agence'),
                IconEntry::make('is_valide')->label('Est Valide')->boolean(),

                RepeatableEntry::make('detailDistribution')
                    ->label("Détails Distribution Agence")
                    ->schema([
                        TextEntry::make('article.reference')->label('Référence'),
                        TextEntry::make('article.nom')->label('Article'),
                        TextEntry::make('article.categorieArticle.nom_categorie')->label('Categorie'),
                        TextEntry::make('article.marque.nom_marque')->label('Marque'),
                        // TextEntry::make('article.couleur.nom')->label('Couleur'),
                        // TextEntry::make('article.taille.taille')->label('Taille'),
                        TextEntry::make('article.prix_vente')->label('Prix (XOF)'),
                        TextEntry::make('quantite')->label('Quantité'),
                    ])
                    ->columns(6)
                    ->columnSpanFull()
                    
            ]);
    }
}
