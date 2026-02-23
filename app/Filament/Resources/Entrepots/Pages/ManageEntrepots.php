<?php

namespace App\Filament\Resources\Entrepots\Pages;

use App\Filament\Resources\Entrepots\EntrepotResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageEntrepots extends ManageRecords
{
    protected static string $resource = EntrepotResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
