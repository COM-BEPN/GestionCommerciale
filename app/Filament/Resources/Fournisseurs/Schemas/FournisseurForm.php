<?php

namespace App\Filament\Resources\Fournisseurs\Schemas;

use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

class FournisseurForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nom')
                    ->required(),
                TextInput::make('adresse'),
                TextInput::make('telephone')
                   ->label('Téléphone'),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
                TextInput::make('contact'),
                Hidden::make('user_id')
                    ->default(fn () => Auth::id()),
                Select::make('entreprise_id')
                    ->relationship('entreprise', 'nom')
                    ->label('Entreprise')
                    ->searchable()
                    ->preload()
                    ->required(),
            ]);
    }
}
