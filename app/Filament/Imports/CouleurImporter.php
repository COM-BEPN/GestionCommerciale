<?php

namespace App\Filament\Imports;

use App\Models\Couleur;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;

class CouleurImporter extends Importer
{
    protected static ?string $model = Couleur::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('nom')
                ->requiredMapping()
                ->rules(['required', 'max:191'])
                ->examples(['BlANC', 'ROUGE', 'ORANGE']),

            // ImportColumn::make('user_id')
            //     ->requiredMapping()
            //     ->numeric()
            //     ->rules(['required', 'integer']),
        ];
    }

    public function resolveRecord(): Couleur
    {
        return Couleur::firstOrNew([
            'nom' => $this->data['nom'],
        ]);
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your couleur import has completed and ' . Number::format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}
