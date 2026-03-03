<?php

namespace App\Filament\Exports;

use App\Models\Agence;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

class AgenceExporter extends Exporter
{
    protected static ?string $model = Agence::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('nombre')
                ->state(function (){
                    static $numero = 1;
                    return $numero++;
                })
                ->label('N°'),
            ExportColumn::make('numero')
                ->label('RERENCE'),
            ExportColumn::make('nom')
                ->label('NOM'),
            ExportColumn::make('adresse')
                ->label('ADRESSE'),
            ExportColumn::make('telephone')
                ->label('TELEPHONE'),
            ExportColumn::make('contact')
                ->label('CONTACT'),
            ExportColumn::make('ville')
                ->label('VILLE'),
            ExportColumn::make('email')
                ->label('EMAIL'),
            // ExportColumn::make('logo')
            //     ->label('LOGO'),
            ExportColumn::make('pied_page')
                ->label('PIED DE PAGE'),
            // ExportColumn::make('status')
            //     ->label('STATUS'),
            ExportColumn::make('entreprise.nom')
                ->label('ENTREPRISE'),
            ExportColumn::make('user.name')
                ->label('OPERATEUR'),
            ExportColumn::make('created_at')
                ->label('DATE CREATION'),
            // ExportColumn::make('updated_at')
            //     ->label('DATE DE MODIFICATION'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your agence export has completed and ' . Number::format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }
}
