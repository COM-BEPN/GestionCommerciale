<?php

namespace App\Filament\Resources\Ventes\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;

class VenteInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('reference')
                    ->placeholder('-'),
                TextEntry::make('client.nom')
                    ->label('Client'),
                TextEntry::make('agence.nom')
                    ->label('Agence'),
                TextEntry::make('montant_brut')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('remise')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('montant_hors_taxe')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('tva')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('montant_ttc')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('avance')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('solde')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('statut')
                    ->placeholder('-'),
                // TextEntry::make('cloture')
                //     ->placeholder('-'),
                TextEntry::make('avoir')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('date_vente')
                    ->dateTime(),
                TextEntry::make('code_avoir')
                    ->placeholder('-'),
                TextEntry::make('user.name')
                    ->label('Operateur'),
                TextEntry::make('entreprise.nom')
                    ->label('Entreprise'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),

                RepeatableEntry::make('detailVentes')
                            ->label("Détails Vente")
                            ->columnSpanFull()
                            ->table([
                    TableColumn::make('ARTICLE'),
                    TableColumn::make('QTE'),
                    TableColumn::make('PRIX'),
                    TableColumn::make('TOTAL'),
                        ])
                    ->schema([
                        // TextEntry::make('article')->label('Article')
                        //     ->formatStateUsing(fn ($state, $record) => $record->article->categorieArticle?->nom_categorie ." ". $record->article->nom . ' (' . $record->article->reference . ')' ),
                         TextEntry::make('id')
                            ->label('Désignation')
                            ->formatStateUsing(function ($state, $record) {
                                if ($record->type === "ARTICLE" && $record->article) {
                                    return "{$record->article->categorieArticle?->nom_categorie} {$record->article->nom} ({$record->article->reference})";
                                }

                                if ($record->type === "SERVICE" && $record->service) {
                                    return "{$record->service->type_service?->nom} - {$record->service->designation}";
                                }

                                return '-';
                            }),
                            TextEntry::make('quantite')->label('Quantité'),
                        TextEntry::make('prix_unitaire')->label('Prix unitaire'),
                        TextEntry::make('montant')->label('Total'),
                    ])
                    ->columns(5)
            ]);
    }
}
