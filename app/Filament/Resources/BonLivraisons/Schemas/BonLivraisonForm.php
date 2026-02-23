<?php

namespace App\Filament\Resources\BonLivraisons\Schemas;

use App\Models\Article;
use App\Models\DetailVente;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;

class BonLivraisonForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('vente_id')
                        ->label('Facture')
                        ->relationship('vente', 'reference',
                         fn ($query, $livewire) => $query->where(function ($q) use ($livewire) {
                            $q->where('statut', '!=', 'LIVRE');
                        }))
                        ->required()
                        ->searchable()
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set) {
                            if (!$state) return;

                            $details = DetailVente::where('vente_id', $state)
                                                        //    ->where('is_approvisionne', 0)
                                                           ->with('article')->get();

                            $repeaterData = $details->map(function ($detail) {
                                return [
                                    'detail_vente_id' => $detail->id,
                                    'article_id' => $detail->article_id,
                                    'article_nom' => $detail->article->nom,
                                    'quantite' => $detail->quantite,
                                ];
                            })->toArray();

                            $set('detailsBonLivraison', $repeaterData);

                        $vente = \App\Models\Vente::find($state);
                        if (! $vente) return;
                        $set('client_id', $vente->client_id);
                        $set('agence_id', $vente->agence_id);
                        }),

                Select::make('client_id')
                    ->label('Client')
                    ->relationship('client', 'nom')
                    ->default('client')
                    ->searchable()
                    ->required()
                    ->preload()
                    ->reactive()
                    ->getSearchResultsUsing(function (string $search) {
                        return \App\Models\Client::query()
                            ->where('nom', 'like', "%{$search}%")
                            ->orWhere('telephone', 'like', "%{$search}%")
                            ->orWhere('adresse', 'like', "%{$search}%")
                            ->limit(50)
                            ->get()
                            ->mapWithKeys(function ($client) {
                                return [
                                    $client->id => "{$client->nom} ({$client->telephone} - {$client->adresse})",
                                ];
                            })
                            ->toArray();
                    })
                    ->getOptionLabelUsing(function ($value): ?string {
                        $client = \App\Models\Client::find($value);
                        return $client
                            ? "{$client->nom} ({$client->telephone} - {$client->adresse})"
                            : null;
                    }),
               
                Select::make('agence_id')
                    ->relationship('agence', 'nom')
                    ->required()
                    ->default(fn (callable $get) => $get('agence'))
                    ->label('Agence'),
                DateTimePicker::make('date_livraison')
                    ->default(fn () => \Illuminate\Support\Carbon::now())
                    ->required(),
                Select::make('statut')
                    ->options([
                            'EN_ATTENTE' => 'EN ATTENTE',
                            'LIVRE PARTIEL' => 'LIVRE PARTIEL',
                            'LIVRE' => 'LIVRE',
                        ])
                    ->default('EN_ATTENTE'),
                Hidden::make('user_id')
                    ->default(fn () => Auth::id()),
                Hidden::make('entreprise_id')
                    ->default(fn () => Auth::user()->entreprise_id),

                 Repeater::make('detailsBonLivraison')
                    ->relationship('detailsBonLivraison')
                    ->label("Détail Bon")
                    ->schema([

                Hidden::make('article_id'),
                Hidden::make('qterest'),

                TextInput::make('article_nom')
                    ->label('Article')
                    ->readOnly()
                    ->columnSpan(2)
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
                    ->readOnly()
                    ->minValue(1)
                    ->maxValue(fn (callable $get) => $get('qterest')) 
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        $quantite = floatval($state ?? 0);
                    }),
                TextInput::make('qte_livre')
                    ->label('Quantité livré')
                    ->numeric()
                    ->reactive()
                    ->maxValue(fn (callable $get) => $get('quantite')),
                    ])
                    ->columns(4)
                    ->createItemButtonLabel('Ajouter un article')
                    ->columnSpanFull()
            ]);
    }
}
