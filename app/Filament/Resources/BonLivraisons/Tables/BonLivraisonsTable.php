<?php

namespace App\Filament\Resources\BonLivraisons\Tables;

use App\Models\BonLivraison;
use App\Models\Vente;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BonLivraisonsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference')
                    ->searchable(),
                TextColumn::make('vente.reference')
                    ->label('Vente')
                    ->sortable()
                    ->url(fn (BonLivraison $record): string => route('filament.admin.resources.ventes.view', ['record' => $record->vente_id]))
                     ->openUrlInNewTab(),
                TextColumn::make('client.nom')
                    ->label('Client')
                    ->sortable(),
                TextColumn::make('agence.nom')
                    ->label('Agence')
                    ->sortable(),
                TextColumn::make('date_livraison')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('statut')
                    ->searchable()
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'LIVRE' => 'success',
                        'LIVRE PARTIEL' => 'primary',
                        'EN_ATTENTE' => 'danger',
                    }),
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
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
