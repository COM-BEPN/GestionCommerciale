<?php

namespace App\Filament\Resources\StockAgences\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StockAgenceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('stock_alerte')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('stock')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('article_id')
                    ->required()
                    ->numeric(),
                TextInput::make('agence_id')
                    ->required()
                    ->numeric(),
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('entreprise_id')
                    ->required()
                    ->numeric(),
            ]);
    }
}
