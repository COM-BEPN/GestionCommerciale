<?php

namespace App\Filament\Resources\Clients\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ClientInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('code_client')
                    ->placeholder('-'),
                    TextEntry::make('typeClient.designation')
                        ->label('Type Client'),
                TextEntry::make('nom')
                    ->label("Raison Sociale/Nom Client"),
                TextEntry::make('conditionCommerciale.designation')
                    ->label('Condition Commerciale'),
                TextEntry::make('email')
                    ->label('Email')
                    ->placeholder('-'),
                TextEntry::make('telephone')
                    ->label('Téléphone')
                    ->placeholder('-'),
                TextEntry::make('ville')
                    ->placeholder('-'),
                TextEntry::make('adresse')
                    ->placeholder('-'),
                TextEntry::make('numero_fiscale')
                    ->label('Numéro Fiscale')
                    ->placeholder('-'),
                
                
                TextEntry::make('user.name')
                    ->label('Opéreateur'),
                TextEntry::make('entreprise.nom')->label('Entreprise'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
