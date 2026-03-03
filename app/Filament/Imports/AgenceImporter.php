<?php

namespace App\Filament\Imports;

use App\Models\Agence;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;

class AgenceImporter extends Importer
{
    protected static ?string $model = Agence::class;

    public static function getColumns(): array
    {
        return [
            // ImportColumn::make('numero')
            //     ->rules(['max:191']),
            ImportColumn::make('nom')
                ->requiredMapping()
                ->rules(['required', 'max:191'])
                ->examples(['AGENCE COCODY', 'AGENCE ADJAME']),
            ImportColumn::make('adresse')
                ->examples(['Cocody Angre 7eme tranche', 'Adjame Zone Industrielle']),
            ImportColumn::make('telephone')
                ->requiredMapping()
                ->rules(['required', 'max:191'])
                ->examples(['01 23 45 67 89', '02 34 56 78 90']),
            ImportColumn::make('contact')
                ->rules(['max:191'])
                ->examples(['227 12 34 56 78', '227 23 45 67 89']),
            ImportColumn::make('ville')
                ->rules(['max:191'])
                ->examples(['ABIDJAN', 'SAN PEDRO']),
            ImportColumn::make('email')
                ->rules(['email', 'max:191'])
                ->examples(['agence@cocody.com', 'agence@adjame.com']),
            // ImportColumn::make('logo'),
            ImportColumn::make('pied_page')
                ->examples(['Cocody Angre 7eme tranche', 'Adjame Zone Industrielle']),
            // ImportColumn::make('status')
            //     ->requiredMapping()
            //     ->boolean()
            //     ->rules(['required', 'boolean']),
            ImportColumn::make('entreprise_id')
                ->requiredMapping()
                ->numeric()
                ->rules(['required', 'integer'])
                ->label('ID Entreprise')
                ->examples(['1', '1']),
            // ImportColumn::make('user_id')
            //     ->requiredMapping()
            //     ->numeric()
            //     ->rules(['required', 'integer']),
        ];
    }

    public function resolveRecord(): Agence
    {
        return Agence::firstOrNew([
            'nom' => $this->data['nom'],
            'entreprise_id' => $this->data['entreprise_id'],
        ]);
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your agence import has completed and ' . Number::format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}
