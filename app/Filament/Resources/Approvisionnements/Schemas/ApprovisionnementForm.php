<?php

namespace App\Filament\Resources\Approvisionnements\Schemas;

use App\Models\Article;
use Filament\Schemas\Schema;
use App\Models\DetailBonCommande;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;

class ApprovisionnementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
               Select::make('bon_commande_id')
                        ->label('Bon de commande')
                        ->relationship('bonCommande', 'reference',
                         fn ($query, $livewire) => $query->where(function ($q) use ($livewire) {
                            $q->where('statut', '!=', 'Approvisionné')
                            ->orWhere('id', $livewire->record?->bon_commande_id);
                        }))
                        ->required()
                        ->searchable()
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set) {
                            if (!$state) return;

                            $details = DetailBonCommande::where('bon_commande_id', $state)
                                                           ->where('is_approvisionne', 0)
                                                           ->with('article')->get();

                            $repeaterData = $details->map(function ($detail) {
                                return [
                                    'detail_bon_commande_id' => $detail->id,
                                    'article_id' => $detail->article_id,
                                    'article_nom' => $detail->article->nom,
                                    'article_id' => $detail->article_id,
                                    'quantite' => $detail->quantite - $detail->quantite_approvisionnee,
                                    'qterest' => $detail->quantite - $detail->quantite_approvisionnee,
                                    'quantite_approvisionnee' => $detail->quantite_approvisionnee,
                                    'prix_unitaire' => $detail->prix_unitaire,
                                    'total' => round($detail->quantite * $detail->prix_unitaire, 2),
                                ];
                            })->toArray();

                            $set('detailApprovisionnement', $repeaterData);
                        }),
                DateTimePicker::make('date_operation')
                       ->default(fn () => \Illuminate\Support\Carbon::now())
                       ->required(),

                Hidden::make('user_id')
                    ->default(fn () => Auth::id()),
                Hidden::make('entreprise_id')
                    ->default(fn () => Auth::user()->entreprise_id),

                      
                Repeater::make('detailApprovisionnement')
                    ->relationship('detailApprovisionnement')
                    ->label("Détail de l'approvisionnement")
                    ->schema([

                Hidden::make('article_id'),
                Hidden::make('qterest'),

                TextInput::make('article_nom')
                    ->label('Article')
                    ->readOnly()
                    ->reactive() //  permet de recalculer dynamiquement
                    ->default(fn ($get) => Article::find($get('article_id'))?->nom ?? '')
                    ->afterStateHydrated(function (TextInput $component, $state, $record) {
                        if ($record && $record->article_id) {
                            $component->state(Article::find($record->article_id)?->nom ?? '');
                        }
                    }),
                TextInput::make('quantite')
                    ->label('Quantité')
                    ->numeric()
                    ->required()
                    ->reactive()
                    ->minValue(1)
                    ->maxValue(fn (callable $get) => $get('qterest')) 
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        $quantite = floatval($state ?? 0);
                        $prix = floatval($get('prix_unitaire') ?? 0);
                        $set('total', round($quantite * $prix, 2));
                    }),

                        TextInput::make('prix_unitaire')
                            ->label('Prix unitaire')
                            ->numeric()
                            ->nullable()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                $prix = floatval($state ?? 0);
                                $quantite = floatval($get('quantite') ?? 0);
                                $set('total', round($quantite * $prix, 2));
                            }),

                        TextInput::make('total')
                            ->label('Total')
                            ->numeric()
                            ->default(0.0)
                            ->readOnly()
                            ->reactive(),
                    ])
                    ->columns(4)
                    ->createItemButtonLabel('Ajouter un article')
                    ->columnSpanFull()

            ]);
    }
}
