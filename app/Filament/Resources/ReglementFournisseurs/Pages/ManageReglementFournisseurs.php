<?php

namespace App\Filament\Resources\ReglementFournisseurs\Pages;

use App\Filament\Resources\ReglementFournisseurs\ReglementFournisseurResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageReglementFournisseurs extends ManageRecords
{
    protected static string $resource = ReglementFournisseurResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
