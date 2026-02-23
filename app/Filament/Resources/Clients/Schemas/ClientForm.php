<?php

namespace App\Filament\Resources\Clients\Schemas;

use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

class ClientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('type_client_id')
                    ->relationship('typeClient', 'designation')
                    ->label('Type Client')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('condition_commerciale_id')
                    ->relationship('conditionCommerciale', 'designation')
                    ->label('Condition Commerciale')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('nom')
                    ->label("Raison Sociale/Nom Client")
                    ->required(),
                TextInput::make('numero_fiscale')
                    ->label('Numero Fiscale'),
                TextInput::make('email')
                    ->label('Email')
                    ->email(),
                TextInput::make('telephone')
                    ->label('Téléphone')
                    ->required(),
                TextInput::make('ville'),
                TextInput::make('adresse'),
                // TextInput::make('code_client'),
                Hidden::make('user_id')
                    ->default(fn () => Auth::id()),
                Hidden::make('entreprise_id')
                    ->default(fn () => Auth::user()->entreprise_id),
            //    Select::make('entreprise_id')
            //         ->relationship('entreprise', 'nom')
            //         ->label('Entreprise')
            //         ->searchable()
            //         ->default(fn () => Auth::user()->entreprise_id)
            //         ->preload()
            //         ->required(),
            ]);
    }
}
