<?php

namespace App\Filament\Resources\StockAgences\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class StockAgenceInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('article.reference')
                    ->label('Article'),
                    TextEntry::make('stock')
                    ->numeric(),
                    TextEntry::make('stock_alerte')
                        ->numeric(),
                TextEntry::make('agence.nom')
                    ->label('Agence'),
                TextEntry::make('user.name')
                    ->label('Opérateur'),
                TextEntry::make('entreprise.nom')
                    ->label('Entreprise'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
