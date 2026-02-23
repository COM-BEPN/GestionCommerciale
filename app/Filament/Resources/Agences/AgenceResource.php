<?php

namespace App\Filament\Resources\Agences;

use App\Filament\Resources\Agences\Pages\CreateAgence;
use App\Filament\Resources\Agences\Pages\EditAgence;
use App\Filament\Resources\Agences\Pages\ListAgences;
use App\Filament\Resources\Agences\Pages\ViewAgence;
use App\Filament\Resources\Agences\Schemas\AgenceForm;
use App\Filament\Resources\Agences\Schemas\AgenceInfolist;
use App\Filament\Resources\Agences\Tables\AgencesTable;
use App\Models\Agence;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AgenceResource extends Resource
{
    protected static ?string $model = Agence::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
        protected static string | UnitEnum | null $navigationGroup = 'PARAMETRAGE';
        protected static ?int $navigationSort = 2;
    protected static ?string $recordTitleAttribute = 'nom';

    public static function form(Schema $schema): Schema
    {
        return AgenceForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AgenceInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AgencesTable::configure($table);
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
            'index' => ListAgences::route('/'),
            'create' => CreateAgence::route('/create'),
            'view' => ViewAgence::route('/{record}'),
            'edit' => EditAgence::route('/{record}/edit'),
        ];
    }
}
