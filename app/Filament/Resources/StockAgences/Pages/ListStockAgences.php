<?php

namespace App\Filament\Resources\StockAgences\Pages;

use App\Filament\Resources\StockAgences\StockAgenceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStockAgences extends ListRecords
{
    protected static string $resource = StockAgenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
