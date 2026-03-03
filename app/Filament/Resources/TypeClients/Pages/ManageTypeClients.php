<?php

namespace App\Filament\Resources\TypeClients\Pages;

use App\Filament\Imports\TypeClientImporter;
use App\Filament\Resources\TypeClients\TypeClientResource;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ManageRecords;

class ManageTypeClients extends ManageRecords
{
    protected static string $resource = TypeClientResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),

            ImportAction::make()
                ->importer(TypeClientImporter::class)
                ->label('Importer des TypeClients')
        ];
    }
}
