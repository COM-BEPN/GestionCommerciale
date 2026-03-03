<?php

namespace App\Filament\Exports;

use App\Models\Service;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

class ServiceExporter extends Exporter
{
    protected static ?string $model = Service::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('nombre')
                ->state(function (){
                    static $numero = 1;
                    return $numero++;
                })
                ->label('N°'),
            ExportColumn::make('designation')
                ->label('DESIGNATION'),
            ExportColumn::make('prix')
                ->label('PRIX'),
            ExportColumn::make('Detail')
                ->label('DETAIL'),
            ExportColumn::make('typeService.nom')
                ->label('TYPE SERVICE'),
            ExportColumn::make('user.name')
                ->label('OPÉRATEUR'),
            ExportColumn::make('entreprise.nom')
                ->label('ENTREPRISE'),
            ExportColumn::make('created_at')
                ->label('DATE CREATION'),
            // ExportColumn::make('updated_at'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your service export has completed and ' . Number::format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }
}
