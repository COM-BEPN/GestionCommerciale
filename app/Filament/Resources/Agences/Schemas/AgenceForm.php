<?php

namespace App\Filament\Resources\Agences\Schemas;

use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;

class AgenceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
               
                Select::make('entreprise_id')
                    ->relationship('entreprise', 'nom')
                    ->label('Entreprise')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('nom')
                    ->required()
                    ->label('Nom Agence'),
                TextInput::make('adresse'),
                TextInput::make('telephone')
                    ->label('Téléphone')
                    ->required(),
                TextInput::make('contact')
                    ->label('Contact') ,
                TextInput::make('ville')
                    ->label('Ville') ,
                TextInput::make('email')
                    ->label('Email')
                    ->email(),
                FileUpload::make('logo')
                    ->label('Logo')
                    ->disk('public')
                    ->directory('Logo')
                    ->visibility('public')
                    ->imagePreviewHeight('150')
                    ->enableDownload()
                    ->enableOpen()
                    ->openable()
                    ->previewable(),
                Textarea::make('pied_page')
                    ->columnSpanFull(),
                Toggle::make('status')
                    ->default(true),
                Hidden::make('user_id')
                    ->default(fn () => Auth::id()),
            ]);
    }
}
