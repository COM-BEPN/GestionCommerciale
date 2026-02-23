<?php

namespace App\Filament\Resources\StockAgences;

use App\Filament\Resources\StockAgences\Pages\CreateStockAgence;
use App\Filament\Resources\StockAgences\Pages\EditStockAgence;
use App\Filament\Resources\StockAgences\Pages\ListStockAgences;
use App\Filament\Resources\StockAgences\Pages\ViewStockAgence;
use App\Filament\Resources\StockAgences\Schemas\StockAgenceForm;
use App\Filament\Resources\StockAgences\Schemas\StockAgenceInfolist;
use App\Filament\Resources\StockAgences\Tables\StockAgencesTable;
use App\Models\StockAgence;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class StockAgenceResource extends Resource
{
    protected static ?string $model = StockAgence::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | UnitEnum | null $navigationGroup = 'GESTION AGENCES';
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'article.reference';

    public static function form(Schema $schema): Schema
    {
        return StockAgenceForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return StockAgenceInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StockAgencesTable::configure($table);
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
            'index' => ListStockAgences::route('/'),
            'create' => CreateStockAgence::route('/create'),
            'view' => ViewStockAgence::route('/{record}'),
            'edit' => EditStockAgence::route('/{record}/edit'),
        ];
    }
}
