<?php

namespace App\Filament\Resources\Entreprises\Pages;

use App\Filament\Imports\EntrepriseImporter;
use App\Filament\Resources\Entreprises\EntrepriseResource;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ListRecords;

class ListEntreprises extends ListRecords
{
    protected static string $resource = EntrepriseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),

             ImportAction::make()
                ->importer(EntrepriseImporter::class)
                ->label('Importer')
        ];
    }
}
