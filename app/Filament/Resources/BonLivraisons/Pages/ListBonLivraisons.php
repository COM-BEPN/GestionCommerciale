<?php

namespace App\Filament\Resources\BonLivraisons\Pages;

use App\Filament\Resources\BonLivraisons\BonLivraisonResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBonLivraisons extends ListRecords
{
    protected static string $resource = BonLivraisonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
