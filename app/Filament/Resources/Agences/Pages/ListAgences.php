<?php

namespace App\Filament\Resources\Agences\Pages;

use App\Filament\Imports\AgenceImporter;
use App\Filament\Resources\Agences\AgenceResource;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ListRecords;

class ListAgences extends ListRecords
{
    protected static string $resource = AgenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),

             ImportAction::make()
                ->importer(AgenceImporter::class)
                ->label('Importer')
        ];
    }
}
