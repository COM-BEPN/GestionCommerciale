<?php

namespace App\Filament\Resources\TypeClients\Pages;

use App\Filament\Resources\TypeClients\TypeClientResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageTypeClients extends ManageRecords
{
    protected static string $resource = TypeClientResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
