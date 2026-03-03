<?php

namespace App\Filament\Resources\ConditionCommerciales\Pages;

use App\Filament\Imports\ConditionCommercialeImporter;
use App\Filament\Resources\ConditionCommerciales\ConditionCommercialeResource;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ManageRecords;

class ManageConditionCommerciales extends ManageRecords
{
    protected static string $resource = ConditionCommercialeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),

            ImportAction::make()
                ->importer(ConditionCommercialeImporter::class)
                ->label('Importer')
        ];
    }
}
