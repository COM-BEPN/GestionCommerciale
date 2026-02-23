<?php

namespace App\Filament\Resources\Tailles\Pages;

use App\Filament\Imports\TailleImporter;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ManageRecords;
use App\Filament\Resources\Tailles\TailleResource;

class ManageTailles extends ManageRecords
{
    protected static string $resource = TailleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            ImportAction::make()
                ->importer(TailleImporter::class)
                ->label('Importer des Tailles')
        ];
    }
}
