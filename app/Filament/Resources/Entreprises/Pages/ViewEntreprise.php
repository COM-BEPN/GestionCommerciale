<?php

namespace App\Filament\Resources\Entreprises\Pages;

use App\Filament\Resources\Entreprises\EntrepriseResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewEntreprise extends ViewRecord
{
    protected static string $resource = EntrepriseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
