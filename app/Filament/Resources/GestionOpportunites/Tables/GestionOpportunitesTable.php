<?php

namespace App\Filament\Resources\GestionOpportunites\Tables;

use Filament\Tables\Table;
use Filament\Actions\BulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Notifications\Notification;

class GestionOpportunitesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('designation')
                    ->searchable()
                    ->label('Opportunité'),

                TextColumn::make('probabilite')
                    ->searchable()
                    ->label('Probabilité'),
                TextColumn::make('priorite')
                    ->searchable()
                    ->label('Priorité')
                     ->badge()
                        ->color(fn ($state) => match ((int) $state) {
                            1 => 'gray',
                            2 => 'warning',
                            3 => 'danger',
                            default => 'info',
                        })
                        ->formatStateUsing(fn ($state) => match ((int) $state) {
                            1 => 'Auccune',
                            2 => 'Élevée',
                            3 => 'Très Élevée',
                            default => '-',
                        }),
                TextColumn::make('statut')
                    ->searchable()
                    ->badge()
                     ->color(fn (string $state): string => match ($state) {
                  
                    "NOUVEAU"=>"gray",
                    "QUALIFIE"=>"info",
                    "PROPOSITION"=>"warning",
                    "GAGNE"=>"success",
                    "PERDU"=>"danger",
                }),
                IconColumn::make('etat')
                    ->boolean(),
                TextColumn::make('lieu')
                    ->searchable(),
                TextColumn::make('date_visite')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('date_fermeture')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('revenu')
                    ->searchable()
                    ->label('Revenu attendu'),
                TextColumn::make('client.nom')
                    ->label('Client')
                    ->sortable(),
                TextColumn::make('ContactClient.nom')
                    ->label('Contact')
                    ->sortable(),
                TextColumn::make('employe.nom')
                    ->label('Responsable')
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Opérateur')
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
                    // DeleteBulkAction::make(),
                    
                ])
            ])

        ->bulkActions([ 
                BulkAction::make("Valider les Etats")
                        ->icon('heroicon-o-check')
                        ->color('success')
                        ->requiresConfirmation()
                       ->action(function ($records) {
                          $validatedCount = 0;
                          $skippedCount = 0;
                          $idsValide = $records
                            ->where('etat', 0)
                            ->pluck('id');

                        $validatedCount = $idsValide->count();
                        $skippedCount = $records->count() - $validatedCount;
                        //dd('skip',$skippedCount,'valide', $validatedCount );
                        if ($validatedCount > 0) {
                            \App\Models\GestionOpportunite::whereIn('id', $idsValide)
                                ->update(['etat' => 1]);
                        }

                Notification::make()
                    ->title('Validation terminée')
                    ->body(
                        "{$validatedCount} validée(s) | {$skippedCount} ignorée(s)"
                    )
                    ->success()
                    ->send();
                    })
                                
                    ->deselectRecordsAfterCompletion(),

              DeleteBulkAction::make(),
            ]);
    }
}
