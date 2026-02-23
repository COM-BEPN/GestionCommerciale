<?php

namespace App\Filament\Resources\Services;

use BackedEnum;
use App\Models\Service;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Actions\DeleteAction;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use App\Filament\Resources\Services\Pages\ManageServices;
use UnitEnum;


class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

     protected static string | UnitEnum | null $navigationGroup = 'PARAMETRAGE';
     protected static ?int $navigationSort = 3;
    protected static ?string $recordTitleAttribute = 'designation';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('type_service_id')
                        ->label('Type')
                        ->relationship('type_service', 'nom')
                        ->searchable()
                        ->required()
                        ->preload(),
                TextInput::make('designation')
                    ->required(),
                TextInput::make('prix'),
                Textarea::make('Detail')
                    ->columnSpanFull(),
                Hidden::make('user_id')
                    ->default(fn () => Auth::id()),

                Hidden::make('entreprise_id')
                    ->default(fn () => Auth::user()->entreprise_id),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('type_service.nom')
                ->label('Type Service'),
                TextEntry::make('designation'),
                TextEntry::make('prix')
                    ->placeholder('-'),
                TextEntry::make('Detail')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('user.name')
                 ->label('Utilisateur'),
                TextEntry::make('entreprise.nom')
                    ->label('Entreprise'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('designation')
            ->columns([
                TextColumn::make('type_service.nom')
                    ->label('Type Service')
                    ->searchable(),
                TextColumn::make('designation')
                    ->searchable(),
                TextColumn::make('prix')
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label('Utilisateur')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('entreprise.nom')
                    ->label('Entreprise')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageServices::route('/'),
        ];
    }
}
