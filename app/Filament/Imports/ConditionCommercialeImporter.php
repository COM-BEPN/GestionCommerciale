<?php

namespace App\Filament\Imports;

use App\Models\ConditionCommerciale;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;

class ConditionCommercialeImporter extends Importer
{
    protected static ?string $model = ConditionCommerciale::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('designation')
                ->requiredMapping()
                    ->examples(['Condition Commerciale 1','Condition Commerciale 2'])
                ->rules(['required', 'max:191']),
            ImportColumn::make('detail')
                  ->examples(['Detail condition commerciale 1','Detail condition commerciale 2']),
            // ImportColumn::make('user_id')
            //     ->requiredMapping()
            //     ->numeric()
            //     ->rules(['required', 'integer']),
        ];
    }

    public function resolveRecord(): ConditionCommerciale
    {
        return ConditionCommerciale::firstOrNew([
            'designation' => $this->data['designation'],
        ]);
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your condition commerciale import has completed and ' . Number::format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}
