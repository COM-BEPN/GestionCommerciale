<?php

namespace App\Filament\Resources\Entreprises;

use App\Filament\Resources\Entreprises\Pages\CreateEntreprise;
use App\Filament\Resources\Entreprises\Pages\EditEntreprise;
use App\Filament\Resources\Entreprises\Pages\ListEntreprises;
use App\Filament\Resources\Entreprises\Pages\ViewEntreprise;
use App\Filament\Resources\Entreprises\Schemas\EntrepriseForm;
use App\Filament\Resources\Entreprises\Schemas\EntrepriseInfolist;
use App\Filament\Resources\Entreprises\Tables\EntreprisesTable;
use App\Models\Entreprise;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
class EntrepriseResource extends Resource
{
    protected static ?string $model = Entreprise::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | UnitEnum | null $navigationGroup = 'PARAMETRAGE';
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'nom';

    public static function form(Schema $schema): Schema
    {
        return EntrepriseForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return EntrepriseInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EntreprisesTable::configure($table);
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
            'index' => ListEntreprises::route('/'),
            'create' => CreateEntreprise::route('/create'),
            'view' => ViewEntreprise::route('/{record}'),
            'edit' => EditEntreprise::route('/{record}/edit'),
        ];
    }
}
