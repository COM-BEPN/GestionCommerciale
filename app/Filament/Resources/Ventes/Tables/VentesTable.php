<?php

namespace App\Filament\Resources\Ventes\Tables;

use App\Models\User;
use App\Models\Agence;
use Filament\Tables\Table;
use Filament\Actions\BulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Width;
use Filament\Tables\Filters\Filter;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Notifications\Notification;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class VentesTable
{
    public static function configure(Table $table): Table
    {
        return $table
           ->defaultSort('date_vente', 'desc')
            ->columns([
                TextColumn::make('date_vente')->label('Date de Vente')->dateTime('d-m-Y H:i')->sortable(),
                TextColumn::make('reference')->label('Référence')->searchable()->sortable(),
                TextColumn::make('client.nom')->label('Client')->searchable()->sortable(),
                TextColumn::make('agence.nom')->label('Agence')->searchable()->sortable(),
                TextColumn::make('montant_ttc')->label('Montant TTC')->money('XAF', true)->sortable(),
                TextColumn::make('avance')->label('Avance')->money('XAF', true)->sortable(),
                TextColumn::make('solde')->label('Solde')->money('XAF', true)->sortable(),
                TextColumn::make('statut')->label('Statut')->sortable()
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'SOLDEE' => 'success',
                    'PAS SOLDEE' => 'danger',
                }),
                IconColumn::make('bon_livraison')
                  ->icon(fn (string $state): Heroicon => match ($state) {
                    '0' => Heroicon::OutlinedShoppingBag,
                    '1' => Heroicon::OutlinedTruck,
                })
                ->boolean(),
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

                  Filter::make('date_vente')
                        ->schema([
                            DatePicker::make('created_from')->label('Debut'),
                            DatePicker::make('created_until')->label('Fin'),
                        ])
                        ->query(function (Builder $query, array $data): Builder {
                            return $query
                                ->when(
                                    $data['created_from'],
                                    fn (Builder $query, $date): Builder => $query->whereDate('date_vente', '>=', $date),
                                )
                                ->when(
                                    $data['created_until'],
                                    fn (Builder $query, $date): Builder => $query->whereDate('date_vente', '<=', $date),
                                );
                        })
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    BulkAction::make('Creation Bon Livraison')
                                ->label('Création Bon de Livraison')
                                ->icon('heroicon-m-truck')
                                ->action(function (Collection $records) {
                                    foreach ($records as $record) {
                                        try {
                                            if ($record->bon_livraison) {
                                                continue;
                                            }
                                             $record->creationBonLivraison(Auth::id());
                                            } catch (\Throwable $e) {

                                                Notification::make()
                                                    ->title('Erreur lors de la Création')
                                                    ->body($e->getMessage())
                                                    ->danger()
                                                    ->send();
                                                continue;
                                            }
                                    }
                                    
                                    Notification::make()
                                        ->title('Bons de livraison générés avec succès')
                                        ->success()
                                        ->send();
                                })
                                ->requiresConfirmation() // Optionnel : demande une confirmation avant exécution
                                ->color('success') 
               


                ]),
            ]);
           
    }
}
