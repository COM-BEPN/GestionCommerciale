<?php

namespace App\Filament\Resources\TypeServices\Pages;

use App\Filament\Imports\TypeServiceImporter;
use App\Filament\Resources\TypeServices\TypeServiceResource;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ManageRecords;

class ManageTypeServices extends ManageRecords
{
    protected static string $resource = TypeServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),

             ImportAction::make()
                ->importer(TypeServiceImporter::class)
                ->label('Importer')
        ];
    }
}
