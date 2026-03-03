<?php

namespace App\Filament\Imports;

use App\Models\CategorieArticle;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;

class CategorieArticleImporter extends Importer
{
    protected static ?string $model = CategorieArticle::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('type_categorie')
                ->requiredMapping()
                 ->examples(['FOURNITURE BUREAU', 'MATERIEL ELECTRONIQUE'])
                ->rules(['required', 'max:191']),
            ImportColumn::make('nom_categorie')
                ->requiredMapping()
                ->examples(['RACCORDEUR', 'ROBINETTERIE'])
                ->rules(['required', 'max:191']),
            // ImportColumn::make('user_id')
            //     ->requiredMapping()
            //     ->numeric()
            //     ->rules(['required', 'integer']),
        ];
    }

    public function resolveRecord(): CategorieArticle
    {
        return CategorieArticle::firstOrNew([
            'nom_categorie' => $this->data['nom_categorie'],
        ]);
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your categorie article import has completed and ' . Number::format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}
