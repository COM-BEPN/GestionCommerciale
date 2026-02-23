<?php

namespace App\Filament\Resources\Marques\Pages;

use App\Filament\Imports\MarqueImporter;
use App\Filament\Resources\Marques\MarqueResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Filament\Actions\ImportAction;
class ManageMarques extends ManageRecords
{
    protected static string $resource = MarqueResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            ImportAction::make()
                ->importer(MarqueImporter::class)
                ->label('Importer des marques')
                
                
            
        ];
    }
}
