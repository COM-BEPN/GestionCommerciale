<?php

namespace App\Filament\Imports;

use App\Models\TypeService;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;

class TypeServiceImporter extends Importer
{
    protected static ?string $model = TypeService::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('nom')
                ->requiredMapping()
                ->rules(['required', 'max:191'])
                ->examples(['Type Service 1', 'Type Service 2']),
            // ImportColumn::make('user_id')
            //     ->requiredMapping()
            //     ->numeric()
            //     ->rules(['required', 'integer']),
        ];
    }

    public function resolveRecord(): TypeService
    {
        return TypeService::firstOrNew([
            'nom' => $this->data['nom'],
        ]);
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your type service import has completed and ' . Number::format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}
