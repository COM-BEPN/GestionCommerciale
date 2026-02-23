<?php

namespace App\Filament\Resources\BonLivraisons\Pages;

use App\Filament\Resources\BonLivraisons\BonLivraisonResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditBonLivraison extends EditRecord
{
    protected static string $resource = BonLivraisonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
