<?php

namespace App\Filament\Resources\GestionOpportunites\Pages;

use App\Filament\Resources\GestionOpportunites\GestionOpportuniteResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditGestionOpportunite extends EditRecord
{
    protected static string $resource = GestionOpportuniteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
