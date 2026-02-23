<?php

namespace App\Filament\Resources\Approvisionnements\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;

class ApprovisionnementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
              TextEntry::make('reference'),
                TextEntry::make('bonCommande.reference')
                    ->label('Bon de commande')
                    ->numeric(),
                TextEntry::make('date_operation')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('user.name')
                    ->label('Opérateur')
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->label('Créé le')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->label('Mis à jour le')
                    ->dateTime()
                    ->placeholder('-'),

                RepeatableEntry::make('detailApprovisionnement')
                    ->label("Détails de l'approvisionnement")
                     ->columnSpanFull()
                     ->table([
                            TableColumn::make('ARTICLE'),
                            TableColumn::make('QTE'),
                            // TableColumn::make('QTE APPROV.'),
                            TableColumn::make('PRIX'),
                            TableColumn::make('TOTAL'),
                        ])
                    ->schema([
                        TextEntry::make('article.nom')->label('Article'),
                        TextEntry::make('quantite')->label('Quantité'),
                        TextEntry::make('prix_unitaire')->label('Prix unitaire'),
                        TextEntry::make('total')->label('Total'),
                    ])
                    ->columns(4)
            ]);
    }
}
