<?php

namespace App\Filament\Resources\StockAgences\Pages;

use App\Filament\Resources\StockAgences\StockAgenceResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditStockAgence extends EditRecord
{
    protected static string $resource = StockAgenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
