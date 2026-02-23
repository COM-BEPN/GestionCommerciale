<?php

namespace App\Filament\Resources\Entreprises\Schemas;

use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;

class EntrepriseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nom')
                    ->required(),
                TextInput::make('adresse'),
                TextInput::make('telephone')
                    ->tel()
                    ->required(),
                TextInput::make('contact'),
                TextInput::make('ville'),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
                TextInput::make('site_web'),
                FileUpload::make('logo')
                    ->label('Logo')
                    ->disk('public')
                    ->directory('Logo')
                    ->visibility('public')
                    ->image()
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
