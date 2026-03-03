<?php

namespace App\Filament\Imports;

use App\Models\Service;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;

class ServiceImporter extends Importer
{
    protected static ?string $model = Service::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('designation')
                ->requiredMapping()
                ->rules(['required', 'max:191'])
                ->examples(['LIVRAISON', 'SERVICE 2']),
            ImportColumn::make('prix')
                ->rules(['max:191'])
                ->examples(['100', '200']),
            ImportColumn::make('Detail')    
                ->examples(['Description du service 1', 'Description du service 2']),
            ImportColumn::make('type_service_id')
                ->requiredMapping()
                ->numeric()
                ->rules(['required', 'integer'])
                ->label('ID Type Service')
                ->examples(['1', '2']),
            // ImportColumn::make('user_id')
            //     ->requiredMapping()
            //     ->numeric()
            //     ->rules(['required', 'integer']),
            ImportColumn::make('entreprise_id')
                ->requiredMapping()
                ->numeric()
                ->rules(['required', 'integer'])
                ->label('ID Entreprise')
                ->examples(['1', '1']),
        ];
    }

    public function resolveRecord(): Service
    {
        return Service::firstOrNew([
            'designation' => $this->data['designation'],
            'type_service_id' => $this->data['type_service_id'],
            'entreprise_id' => $this->data['entreprise_id'],
        ]);
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your service import has completed and ' . Number::format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}
