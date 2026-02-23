<?php

namespace App\Filament\Resources\GestionOpportunites\Pages;

use App\Filament\Resources\GestionOpportunites\GestionOpportuniteResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGestionOpportunites extends ListRecords
{
    protected static string $resource = GestionOpportuniteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
