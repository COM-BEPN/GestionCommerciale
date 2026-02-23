<?php

namespace App\Filament\Resources\ConditionCommerciales\Pages;

use App\Filament\Resources\ConditionCommerciales\ConditionCommercialeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageConditionCommerciales extends ManageRecords
{
    protected static string $resource = ConditionCommercialeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
