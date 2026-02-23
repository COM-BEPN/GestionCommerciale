<?php

namespace App\Filament\Resources\Proformas\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Forms\Components\Repeater\TableColumn;

class ProformasInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('reference'),
                TextEntry::make('client.nom')
                    ->numeric(),
                TextEntry::make('montant_brut')
                    ->numeric(),
                TextEntry::make('remise')
                    ->numeric(),
                TextEntry::make('montant_hors_taxe')
                    ->numeric(),
                TextEntry::make('tva')
                    ->numeric(),
                TextEntry::make('montant_ttc')
                    ->numeric(),
                TextEntry::make('statut')
                    ->placeholder('-'),
               
                TextEntry::make('date_proformas')
                    ->dateTime(),
                TextEntry::make('user.name')
                    ->label('Opérateur'),
                TextEntry::make('vente.reference')
                    ->label('Vente')
                    ->placeholder('-'),
                TextEntry::make('agence.nom')
                    ->label('Agence'),
                // TextEntry::make('entreprise_id')
                //     ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),

                RepeatableEntry::make('detailProformas')
                    ->label("Détails Proformas")
                    ->columnSpanFull()
                     ->table([
                    TableColumn::make('ARTICLE'),
                    TableColumn::make('QTE'),
                    TableColumn::make('PRIX'),
                    TableColumn::make('TOTAL'),
                        ])
                    ->schema([
                        // TextEntry::make('article')->label('Article')
                        // ->formatStateUsing(fn ($state, $record) => $record->article->categorieArticle?->nom_categorie ." ". $record->article->nom . ' (' . $record->article->reference . ')' ),
                       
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
