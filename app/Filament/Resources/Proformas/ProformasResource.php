<?php

namespace App\Filament\Resources\Proformas;

use App\Filament\Resources\Proformas\Pages\CreateProformas;
use App\Filament\Resources\Proformas\Pages\EditProformas;
use App\Filament\Resources\Proformas\Pages\ListProformas;
use App\Filament\Resources\Proformas\Pages\ViewProformas;
use App\Filament\Resources\Proformas\Schemas\ProformasForm;
use App\Filament\Resources\Proformas\Schemas\ProformasInfolist;
use App\Filament\Resources\Proformas\Tables\ProformasTable;
use App\Models\Proformas;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ProformasResource extends Resource
{
    protected static ?string $model = Proformas::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | UnitEnum | null $navigationGroup = 'GESTION FACTURE';
    protected static ?string $recordTitleAttribute = 'reference';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return ProformasForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ProformasInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProformasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProformas::route('/'),
            'create' => CreateProformas::route('/create'),
            'view' => ViewProformas::route('/{record}'),
            'edit' => EditProformas::route('/{record}/edit'),
        ];
    }
}
