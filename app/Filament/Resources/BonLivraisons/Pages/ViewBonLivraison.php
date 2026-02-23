<?php

namespace App\Filament\Resources\BonLivraisons\Pages;

use App\Filament\Resources\BonLivraisons\BonLivraisonResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewBonLivraison extends ViewRecord
{
    protected static string $resource = BonLivraisonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
