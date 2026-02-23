<?php

namespace App\Filament\Resources\BonLivraisons\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;

class BonLivraisonInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('reference')
                    ->placeholder('-'),
                TextEntry::make('vente.reference')
                    ->label('Vente'),
                TextEntry::make('client.nom')
                    ->label('Client'),
                TextEntry::make('agence.nom')
                    ->label('Agence'),
                TextEntry::make('date_livraison')
                    ->dateTime(),
                TextEntry::make('statut'),
                TextEntry::make('user.name')
                    ->label('Utilisateur'),
                TextEntry::make('entreprise.nom')
                    ->label('Entreprise'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                
                RepeatableEntry::make('detailsBonLivraison')
                            ->label("Détails Bon Libraison")
                            ->columnSpanFull()
                            ->table([
                    TableColumn::make('ARTICLE'),
                    TableColumn::make('QTE'),
                    TableColumn::make('QTE LIVRE'),
                        ])
                    ->schema([
                        TextEntry::make('article')->label('Article')
                            ->formatStateUsing(fn ($state, $record) => $record->article->categorieArticle?->nom_categorie ." ". $record->article->nom . ' (' . $record->article->reference . ')' ),
                        TextEntry::make('quantite')->label('Quantité'),
                        TextEntry::make('qte_livre')->label('Qte Livre')
                    ])
                    ->columns(5)
            ]);
    }
}
