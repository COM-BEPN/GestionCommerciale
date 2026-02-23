<?php

namespace App\Filament\Resources\DetailInventaires\Pages;

use App\Filament\Resources\DetailInventaires\DetailInventaireResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageDetailInventaires extends ManageRecords
{
    protected static string $resource = DetailInventaireResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
