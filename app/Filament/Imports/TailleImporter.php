<?php

namespace App\Filament\Imports;

use App\Models\Taille;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;

class TailleImporter extends Importer
{
    protected static ?string $model = Taille::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('taille')
                ->requiredMapping()
                ->rules(['required', 'max:191'])
                ->castStateUsing(fn ($state) => (string) $state)
                 ->examples(["14", "2/5", "5.4"]),
                 ImportColumn::make('user_id')
                 ->requiredMapping()
                 ->numeric()
                 ->label("ID Opérateur")
                 ->examples(["1", "1", "1"]),
               
        ];
    }

    public function resolveRecord(): Taille
    {
        return Taille::firstOrNew([
            'taille' => $this->data['taille'],
        ]);
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your taille import has completed and ' . Number::format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}
