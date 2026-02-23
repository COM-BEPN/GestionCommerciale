<?php

namespace App\Filament\Resources\StockAgences\Pages;

use App\Filament\Resources\StockAgences\StockAgenceResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewStockAgence extends ViewRecord
{
    protected static string $resource = StockAgenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
