<?php

namespace App\Filament\Imports;

use App\Models\Entreprise;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;

class EntrepriseImporter extends Importer
{
    protected static ?string $model = Entreprise::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('nom')
                ->requiredMapping()
                ->rules(['required', 'max:191'])
                ->examples(['SKLAJOIE SA', 'ENTREPRISE B']),
            ImportColumn::make('adresse')
                ->rules(['max:191'])
                ->examples(['123 Rue de la Paix', '456 Avenue sklajoie']),
            ImportColumn::make('telephone')
                ->requiredMapping()
                ->rules(['required', 'max:191'])
                ->examples(['01 23 45 67 89', '02 34 56 78 90']),
            ImportColumn::make('contact')
                ->rules(['max:191'])
                ->examples(['2701010201', '2101020103']),
            ImportColumn::make('ville')
                ->rules(['max:191'])
                ->examples(['ABIDJAN', 'BOUAKE']),
            ImportColumn::make('email')
                ->rules(['email', 'max:191'])
                ->examples(['contact@entreprise.com', 'info@entreprise.com']),
            ImportColumn::make('site_web')
                ->rules(['max:191'])
                ->examples(['https://www.sklajoie.com', 'https://www.entreprise.com']),
            // ImportColumn::make('logo')
            //    ->examples(['logo-entreprise-a.png', 'logo-entreprise-b.png']),
            ImportColumn::make('pied_page')
                ->examples(["sk la joie la reference internationale", 'Pied de page entreprise B']),
            // ImportColumn::make('status')
            //     ->requiredMapping()
            //     ->boolean()
            //     ->rules(['required', 'boolean']),
            // ImportColumn::make('user_id')
            //     ->requiredMapping()
            //     ->numeric()
            //     ->rules(['required', 'integer']),
        ];
    }

    public function resolveRecord(): Entreprise
    {
        return Entreprise::firstOrNew([
            'nom' => $this->data['nom'],
            'ville' => $this->data['ville'],
        ]);
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your entreprise import has completed and ' . Number::format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}
