<?php

namespace App\Filament\Resources\Agences\Pages;

use App\Filament\Resources\Agences\AgenceResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAgence extends ViewRecord
{
    protected static string $resource = AgenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
