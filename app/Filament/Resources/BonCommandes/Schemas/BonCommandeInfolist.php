<?php

namespace App\Filament\Resources\BonCommandes\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;

class BonCommandeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('reference')
                    ->label('Bon de commande')
                    ->numeric(),
                TextEntry::make('date_commande')
                    ->dateTime()
                    ->placeholder('-'),
                  TextEntry::make('total_brut')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('remise')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('total_hors_taxes')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('tva')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('total_ttc')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('avance')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('solde')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('remarques')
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

                RepeatableEntry::make('detailBonCommande')
                    ->label("Détails Bon Commande")
                    ->columnSpanFull()
                     ->table([
                            TableColumn::make('ARTICLE'),
                            TableColumn::make('QTE COMMANDE'),
                            TableColumn::make('QTE RECU.'),
                            TableColumn::make('QTE APPROV.'),
                            TableColumn::make('PRIX'),
                            TableColumn::make('TOTAL'),
                        ])
                    ->schema([
                        TextEntry::make('article.nom')->label('Article'),
                        TextEntry::make('quantite')->label('Quantité'),
                        TextEntry::make('qte_recu')->label('Quantité'),
                        TextEntry::make('quantite_approvisionnee')->label('Qte Approv.'),
                        TextEntry::make('prix_unitaire')->label('Prix unitaire'),
                        TextEntry::make('total')->label('Total'),
                    ])
                    ->columns(5)
            ]);
    }
}
