<?php

namespace App\Filament\Resources\Versements\Tables;

use App\Models\User;
use App\Models\Agence;
use App\Models\Versement;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class VersementsTable
{
    public static function configure(Table $table): Table
    {
        return $table

                ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Date Versement')->dateTime('d-m-Y H:i')->sortable(),
                TextColumn::make('reference')->label('Référence Versement')->searchable()->sortable(),
                TextColumn::make('vente.reference')->label('Référence Vente')->searchable()->sortable()
                ->url(fn (Versement $record): string => route('filament.admin.resources.ventes.view', ['record' => $record->vente_id]))
                     ->openUrlInNewTab(),
                TextColumn::make('montant')->label('Montant')->money('XAF')->sortable(),
                TextColumn::make('mode_paiement')->label('Mode de Paiement')->sortable(),
                TextColumn::make('agence.nom')->label('Agence')->searchable()->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('detail')->label('Détail')->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
            
            ])
            ->filters([
                SelectFilter::make('user_id')
                  ->options(function () {
                        return User::orderBy('name')
                            ->get()
                            ->mapWithKeys(fn ($e) => [$e->id => "{$e->name}"])
                            ->toArray();
                    })
                   ->multiple()
                   ->label('UTILISATEUR'),
                SelectFilter::make('agence_id')
                   ->options(fn (): array => Agence::query()->pluck('nom', 'id')->all())
                   ->multiple()
                   ->label('AGENCE'),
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
