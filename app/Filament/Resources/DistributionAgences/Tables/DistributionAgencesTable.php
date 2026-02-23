<?php

namespace App\Filament\Resources\DistributionAgences\Tables;

use App\Models\Article;
use Filament\Tables\Table;
use App\Models\StockAgence;
use Filament\Actions\BulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Width;
use Illuminate\Support\Facades\Auth;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Notifications\Notification;

class DistributionAgencesTable
{
    public static function configure(Table $table): Table
    {
        return $table
         ->defaultSort('date_operation', 'desc')
            ->columns([
                 TextColumn::make('date_operation')
                        ->dateTime('j M, Y H:i')
                        ->sortable()
                        ->label('Date'),
                TextColumn::make('reference')->label('Référence')->searchable(),
                TextColumn::make('agence.nom')->label('Agence')->searchable(),
                TextColumn::make('user.name')->label('Utilisateur')->searchable(),
                IconColumn::make('is_valide')->label('Est Valide')->boolean(),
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
                    // DeleteBulkAction::make(),
                ]),
            ])

             ->bulkActions([
               BulkAction::make('valider_distribution')
                        ->label('Reception Distribution')
                        ->icon('heroicon-m-check')
                        ->modalHeading("Vous êtes sur le point de réceptionner la/les distributions sélectionnées")
                        ->color('success')
                        ->modalWidth(Width::Medium)
                        ->action(function (\Illuminate\Support\Collection $records) {
                            foreach ($records as $record) {
                                if (!$record->is_valide) {
                                    $record->validerDistribution();
                                }
                            }

                            Notification::make()
                                ->title('Distributions validées avec succès')
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),
                         DeleteBulkAction::make(),
                
                        ]);

    }
}
