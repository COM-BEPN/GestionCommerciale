<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ArticleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nom'),
                TextEntry::make('reference'),
                TextEntry::make('description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('entrepot.nom')
                    ->label('Entrepôt')
                    ->placeholder('-'),
                TextEntry::make('prix_achat')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('prix_vente')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('stock_minimum')
                    ->numeric(),
                TextEntry::make('stock')
                    ->numeric(),
                TextEntry::make('archived')
                    ->numeric(),
                TextEntry::make('type')
                    ->placeholder('-'),
                TextEntry::make('unite'),
                IconEntry::make('stockable')
                    ->boolean(),
                TextEntry::make('user.name')
                    ->numeric(),
                TextEntry::make('categorieArticle.nom_categorie')
                    ->numeric(),
                ImageEntry::make('image')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('marque.nom_marque')
                    ->placeholder('-'),
                TextEntry::make('couleur.nom')
                    ->placeholder('-'),
                TextEntry::make('taille.taille')
                    ->placeholder('-'),
                TextEntry::make('entreprise.nom'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
