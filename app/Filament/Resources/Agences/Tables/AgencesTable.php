<?php

namespace App\Filament\Resources\Agences\Tables;

use App\Filament\Exports\AgenceExporter;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ExportBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AgencesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('numero')
                    ->searchable(),
                TextColumn::make('nom')
                    ->searchable(),
                    TextColumn::make('telephone')
                    ->searchable(),
                    TextColumn::make('contact')
                    ->searchable(),
                    TextColumn::make('ville')
                    ->searchable(),
                    TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                    TextColumn::make('adresse')
                        ->searchable()
                        ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('status')
                    ->boolean(),
                TextColumn::make('entreprise.nom')->label('Entreprise')
                ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('user.name')
                    ->label('Utilisateur')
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
            ])
            ->toolbarActions([
                // BulkActionGroup::make([
                    ExportBulkAction::make()
                        ->exporter(AgenceExporter::class),
                    DeleteBulkAction::make(),

                // ]),
            ]);
    }
}
