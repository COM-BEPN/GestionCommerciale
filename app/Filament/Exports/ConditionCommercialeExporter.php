<?php

namespace App\Filament\Exports;

use App\Models\ConditionCommerciale;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

class ConditionCommercialeExporter extends Exporter
{
    protected static ?string $model = ConditionCommerciale::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('numero')
                ->state(function (){
                    static $numero = 1;
                    return $numero++;
                })
                ->label('N°'),
            ExportColumn::make('designation')
                ->label('DESIGNATION'),
            ExportColumn::make('detail')
                ->label('DÉTAIL'),
            ExportColumn::make('user.name')
                ->label('OPERATEUR'),
            ExportColumn::make('created_at')
                ->label('DATE DE CRÉATION'),
            // ExportColumn::make('updated_at')
            //     ->label('DATE DE MISE À JOUR'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your condition commerciale export has completed and ' . Number::format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }
}
