<?php

namespace App\Filament\Resources\Proformas\Tables;

use App\Models\User;
use App\Models\Vente;
use App\Models\Agence;
use Filament\Tables\Table;
use Filament\Actions\BulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Width;
use Illuminate\Support\Collection;
use Filament\Tables\Filters\Filter;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Notifications\Notification;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ProformasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('date_proformas', 'desc')
            ->columns([
                TextColumn::make('date_proformas')->label('Date')->sortable()->dateTime('d-m-Y H:i'),
                TextColumn::make('reference')->label('Référence')->searchable()->sortable(),
                TextColumn::make('client.nom')->label('Client')->searchable()->sortable(),
                TextColumn::make('agence.nom')->label('Agence')->searchable()->sortable(),
                TextColumn::make('montant_ttc')->label('Montant TTC')->money('XAF', true)->sortable(),
                TextColumn::make('statut')->label('Statut')->sortable(),
                TextColumn::make('agence.nom')->label('Agence')->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('user.name')->label('Utilisateur')->sortable()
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

                  Filter::make('date_proformas')
                ->schema([
                    DatePicker::make('created_from')->label('Debut'),
                    DatePicker::make('created_until')->label('Fin'),
                ])
                ->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when(
                            $data['created_from'],
                            fn (Builder $query, $date): Builder => $query->whereDate('date_devis', '>=', $date),
                        )
                        ->when(
                            $data['created_until'],
                            fn (Builder $query, $date): Builder => $query->whereDate('date_devis', '<=', $date),
                        );
                })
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
                BulkAction::make('transformer_devis_facture')
                    ->label('Transformer en facture')
                    ->icon('heroicon-m-check')
                    ->color('success')
                    ->modalHeading('Vous êtes sur le point de transformer les devis en factures')
                    ->modalWidth(Width::Medium)
                    ->action(function (Collection $records) {

                        foreach ($records as $devis) {
                            try {
                                $devis->transformerEnFacture(Auth::id());
                            } catch (\Throwable $e) {

                                Notification::make()
                                    ->title('Erreur lors de la transformation')
                                    ->body($e->getMessage())
                                    ->danger()
                                    ->send();
                                continue;
                            }
                        }

                        Notification::make()
                            ->title('Transformation terminée')
                            ->success()
                            ->send();
                    })
                    ->deselectRecordsAfterCompletion(),
                        DeleteBulkAction::make(),
                ]);

    }
}
