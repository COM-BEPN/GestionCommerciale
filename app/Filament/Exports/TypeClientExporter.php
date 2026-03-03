<?php

namespace App\Filament\Exports;

use App\Models\TypeClient;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

class TypeClientExporter extends Exporter
{
    protected static ?string $model = TypeClient::class;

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
            ExportColumn::make('detail')
                ->label('DETAIL'),
            ExportColumn::make('user.name')
                ->label('OPERATEUR'),
            ExportColumn::make('created_at')
                ->label('DATE CREATION'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your type client export has completed and ' . Number::format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }
}
