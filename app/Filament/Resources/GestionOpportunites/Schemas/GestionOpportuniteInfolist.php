<?php

namespace App\Filament\Resources\GestionOpportunites\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;

class GestionOpportuniteInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('designation'),
                TextEntry::make('revenu')
                    ->placeholder('-'),
                TextEntry::make('probabilite')
                    ->placeholder('-'),
                TextEntry::make('priorite')
                        ->label('Priorité')
                        ->badge()
                        ->color(fn ($state) => match ((int) $state) {
                            1 => 'gray',
                            2 => 'warning',
                            3 => 'danger',
                            default => 'info',
                        })
                        ->formatStateUsing(fn ($state) => match ((int) $state) {
                            1 => 'Auccune',
                            2 => 'Élevée',
                            3 => 'Très Élevée',
                            default => '-',
                        }),

                TextEntry::make('statut')
                    ->placeholder('-'),
                IconEntry::make('etat')
                    ->boolean(),
                TextEntry::make('lieu')
                    ->placeholder('-'),
                TextEntry::make('date_visite')
                    ->dateTime(),
                TextEntry::make('date_fermeture')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('client.nom')
                        ->label('Client'),
                TextEntry::make('contactClient.nom')
                        ->label("Contact"),
                TextEntry::make('employe.nom')
                        ->label('Responsable'),
                TextEntry::make('user.name')
                        ->label('Opérateur'),
                TextEntry::make('detail')
                            ->placeholder('-')
                             ->html()  
                            ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),

                RepeatableEntry::make('suivieOpportunite')
                    ->label("Suivie Des Opportunites")
                    ->columnSpanFull()
                    ->table([
                TableColumn::make('RESPONSABLE'),
                TableColumn::make('ACTION'),
                TableColumn::make('DATE'),
                TableColumn::make('CONTACT'),
                TableColumn::make('DETAIL'),
                    ])
                ->schema([
                        // TextEntry::make('article')->label('Article')
                        //     ->formatStateUsing(fn ($state, $record) => $record->article->categorieArticle?->nom_categorie ." ". $record->article->nom . ' (' . $record->article->reference . ')' ),
                TextEntry::make('employe_id')
                    ->label('Désignation')
                    ->formatStateUsing(function ($state, $record) {
                       
                      
                            return "{$record->employe?->nom} - {$record->employe?->prenom} ({$record->employe?->poste})";
                      
                    }),
                TextEntry::make('action')->label('Action'),
                TextEntry::make('date_action')->label('Date action'),
                TextEntry::make('contact_client_id')->label('contact client')
                ->formatStateUsing(function ($state, $record) {
                    
                    
                    return "{$record->contactClient?->nom} - {$record->contactClient?->poste} ({$record->contactClient?->telephone})";
                    
                    }),
                    TextEntry::make('detail')->label('Detail')
                    ])
                    ->columns(6)
            ]);
    }
}
