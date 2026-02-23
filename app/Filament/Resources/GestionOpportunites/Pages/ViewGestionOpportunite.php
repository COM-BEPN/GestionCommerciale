<?php

namespace App\Filament\Resources\GestionOpportunites\Pages;

use App\Filament\Resources\GestionOpportunites\GestionOpportuniteResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewGestionOpportunite extends ViewRecord
{
    protected static string $resource = GestionOpportuniteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
