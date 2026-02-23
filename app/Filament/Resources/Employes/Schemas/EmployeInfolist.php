<?php

namespace App\Filament\Resources\Employes\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class EmployeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nom'),
                TextEntry::make('prenom'),
                TextEntry::make('email')
                    ->label('Email address'),
                TextEntry::make('contact')
                    ->placeholder('-'),
                TextEntry::make('adresse')
                    ->placeholder('-'),
                TextEntry::make('poste')
                    ->placeholder('-'),
                TextEntry::make('date_embauche')
                    ->date(),
                 TextEntry::make('user.name')
                    ->label('Utilisateur'),
                  TextEntry::make('agence.nom')
                    ->label('Agence')
                    ->placeholder('-'),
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
