<?php

namespace App\Filament\Resources\BonLivraisons;

use App\Filament\Resources\BonLivraisons\Pages\CreateBonLivraison;
use App\Filament\Resources\BonLivraisons\Pages\EditBonLivraison;
use App\Filament\Resources\BonLivraisons\Pages\ListBonLivraisons;
use App\Filament\Resources\BonLivraisons\Pages\ViewBonLivraison;
use App\Filament\Resources\BonLivraisons\Schemas\BonLivraisonForm;
use App\Filament\Resources\BonLivraisons\Schemas\BonLivraisonInfolist;
use App\Filament\Resources\BonLivraisons\Tables\BonLivraisonsTable;
use App\Models\BonLivraison;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class BonLivraisonResource extends Resource
{
    protected static ?string $model = BonLivraison::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

        protected static string | UnitEnum | null $navigationGroup = 'GESTION FACTURE';
    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'reference';

    public static function form(Schema $schema): Schema
    {
        return BonLivraisonForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BonLivraisonInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BonLivraisonsTable::configure($table);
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
            'index' => ListBonLivraisons::route('/'),
            'create' => CreateBonLivraison::route('/create'),
            'view' => ViewBonLivraison::route('/{record}'),
            'edit' => EditBonLivraison::route('/{record}/edit'),
        ];
    }
}
