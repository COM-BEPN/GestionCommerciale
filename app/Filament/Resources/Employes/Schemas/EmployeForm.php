<?php

namespace App\Filament\Resources\Employes\Schemas;

use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;

class EmployeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nom')
                    ->required(),
                TextInput::make('prenom')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('contact'),
                TextInput::make('adresse'),
                TextInput::make('poste'),
                DatePicker::make('date_embauche')
                    ->required(),
                Hidden::make('user_id')
                    ->default(fn () => Auth::id()),
               Select::make('agence_id')
                    ->relationship('agence', 'nom')
                    ->label('Agence')
                    ->searchable()
                    ->preload(),
                Select::make('entreprise_id')
                    ->relationship('entreprise', 'nom')
                    ->label('Entreprise')
                    ->searchable()
                    ->preload()
                    ->required(),
            ]);
    }
}
