<?php

namespace App\Filament\Resources\GestionOpportunites;

use App\Filament\Resources\GestionOpportunites\Pages\CreateGestionOpportunite;
use App\Filament\Resources\GestionOpportunites\Pages\EditGestionOpportunite;
use App\Filament\Resources\GestionOpportunites\Pages\ListGestionOpportunites;
use App\Filament\Resources\GestionOpportunites\Pages\ViewGestionOpportunite;
use App\Filament\Resources\GestionOpportunites\Schemas\GestionOpportuniteForm;
use App\Filament\Resources\GestionOpportunites\Schemas\GestionOpportuniteInfolist;
use App\Filament\Resources\GestionOpportunites\Tables\GestionOpportunitesTable;
use App\Models\GestionOpportunite;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class GestionOpportuniteResource extends Resource
{
    protected static ?string $model = GestionOpportunite::class;

    protected static string | UnitEnum | null $navigationGroup = 'GESTION CLIENT';
    protected static ?int $navigationSort = 3;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'designation';

    public static function form(Schema $schema): Schema
    {
        return GestionOpportuniteForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return GestionOpportuniteInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GestionOpportunitesTable::configure($table);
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
            'index' => ListGestionOpportunites::route('/'),
            'create' => CreateGestionOpportunite::route('/create'),
            'view' => ViewGestionOpportunite::route('/{record}'),
            'edit' => EditGestionOpportunite::route('/{record}/edit'),
        ];
    }
}
