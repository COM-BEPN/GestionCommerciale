<?php

namespace App\Filament\Resources\Approvisionnements\Pages;

use App\Filament\Resources\Approvisionnements\ApprovisionnementResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditApprovisionnement extends EditRecord
{
    protected static string $resource = ApprovisionnementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
