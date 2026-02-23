<?php

namespace App\Filament\Resources\ContactClients\Pages;

use App\Filament\Resources\ContactClients\ContactClientResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageContactClients extends ManageRecords
{
    protected static string $resource = ContactClientResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
