<?php

namespace App\Filament\Resources\Couleurs\Pages;

use App\Filament\Imports\CouleurImporter;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ManageRecords;
use App\Filament\Resources\Couleurs\CouleurResource;

class ManageCouleurs extends ManageRecords
{
    protected static string $resource = CouleurResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),

            ImportAction::make()
                ->importer(CouleurImporter::class)
                ->label('Importer des Couleurs')
        ];
    }
}
