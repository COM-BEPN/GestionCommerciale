<?php

namespace App\Filament\Imports;

use App\Models\Marque;
use Illuminate\Support\Number;
use Illuminate\Support\Facades\Auth;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Models\Import;

class MarqueImporter extends Importer
{
    protected static ?string $model = Marque::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('nom_marque')
                ->requiredMapping()
                ->rules(['required', 'max:191'])
                 ->examples(['MERCEDES', 'BMW', 'GMC']),
            // ImportColumn::make('user_id')
            //     ->requiredMapping()
            //     ->numeric()
            //     ->label('ID Utilisateur')
            //     ->rules(['required', 'integer'])
            //     ->default(fn () => Auth::id())
            //      ->example('1'),
        ];
    }


    public function resolveRecord(): Marque
    {
        return Marque::firstOrNew([
            'nom_marque' => $this->data['nom_marque'],
        ]);
    }

   

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your marque import has completed and ' . Number::format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}
