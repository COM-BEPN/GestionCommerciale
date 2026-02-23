<?php

namespace App\Filament\Resources\StockAgences\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StockAgencesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('article.reference')
                    ->label('Reference')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('article.nom')
                    ->label('Article')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('article.categorieArticle.nom_categorie')
                    ->label('Categorie')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('article.marque.nom_marque')
                    ->label('Marque')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('article.taille.taille')
                    ->label('Taille')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('article.couleur.nom')
                    ->label('Couleur')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('agence.nom')
                    ->label('Agence')
                    ->sortable()
                     ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('stock')
                     ->numeric()
                     ->sortable()
                     ->searchable(),
                TextColumn::make('stock_alerte')
                         ->numeric()
                         ->sortable()
                          ->toggleable(isToggledHiddenByDefault: true),
               
                // TextColumn::make('user.nom')
                //     ->numeric()
                //     ->sortable(),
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
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
