<?php

namespace App\Filament\Imports;

use App\Models\TypeClient;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;

class TypeClientImporter extends Importer
{
    protected static ?string $model = TypeClient::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('designation')
                ->requiredMapping()
                ->rules(['required', 'max:191'])
                ->examples(['Personne Physique', 'Personne Morale']),
            ImportColumn::make('detail')
                  ->examples(['Detail Cooperation', 'Detail Cooperation']),
            // ImportColumn::make('user_id')
            //     ->requiredMapping()
            //     ->numeric()
            //     ->rules(['required', 'integer']),
        ];
    }

    public function resolveRecord(): TypeClient
    {
        return TypeClient::firstOrNew([
            'designation' => $this->data['designation'],
        ]);
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your type client import has completed and ' . Number::format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}
