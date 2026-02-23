<?php

namespace App\Filament\Resources\Proformas\Schemas;

use App\Models\Client;
use App\Models\Article;
use App\Models\StockAgence;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Wizard;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Forms\Components\DateTimePicker;

class ProformasForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            Wizard::make([
                Step::make('INFORMATION PROFORMAS')
                    ->schema([

                 Grid::make()
                ->schema([
                     Select::make('agence_id')
                      ->relationship('agence', 'nom')
                        ->required()
                        ->searchable()
                        ->reactive()
                        ->preload()
                        ->default(fn () => Auth::user()->agence_id)
                        ->hidden(fn () => Auth::user()->agence_id),
                    Hidden::make('statut')
                        ->default("DEVIS"),
                    Hidden::make('user_id')
                        ->default(fn () => Auth::id()),
                    Select::make('client_id')
                        ->label('Client')
                        ->relationship('client', 'nom')
                        ->searchable()
                        ->required()
                        ->preload()
                        ->createOptionForm([
                            TextInput::make('nom')
                                ->label('Nom')
                                ->required(),
                            TextInput::make('telephone')
                                ->label('Téléphone')
                                ->required(),
                            TextInput::make('email')
                                ->label('Email'),  
                            TextInput::make('ville')
                                ->label('Ville'),      
                            TextInput::make('adresse')
                                ->label('Adresse'),

                            Hidden::make('user_id')
                            ->default(Auth::id()),
                             Hidden::make('entreprise_id')
                                ->default(fn () => Auth::user()->entreprise_id),
                        ])
                    ->createOptionUsing(function (array $data): int {
                        return Client::create($data)->getKey();
                    })
                    ->editOptionForm([
                            TextInput::make('nom')
                                ->label('Nom')
                                ->required(),
                            TextInput::make('telephone')
                                ->label('Téléphone')
                                ->required(),
                            TextInput::make('email')
                                ->label('Email'),
                            TextInput::make('ville')
                                ->label('Ville'),
                            TextInput::make('adresse')
                                ->label('Adresse'),
                                Hidden::make('user_id')
                            ->default(Auth::id()),
                            Hidden::make('entreprise_id')
                                ->default(fn () => Auth::user()->entreprise_id),
                        ])
                        ->updateOptionUsing(function (array $data, Schema $schema) {
                            $schema->getRecord()?->update($data);
                        }),

                    DateTimePicker::make('date_proformas')
                        ->columnSpan(1)
                        ->default(now())
                        ->required(),
                    Hidden::make('entreprise_id')
                                ->default(fn () => Auth::user()->entreprise_id),
                    
                          ])->columns(2),

                    Repeater::make('detailProformas')
                        ->relationship()
                        ->schema([
                            Select::make('type')
                                    ->label('Type')
                                    ->options([
                                        'ARTICLE' => 'Article',
                                        'SERVICE' => 'Service',
                                    ])
                                    ->required()
                                     ->columnSpan(1)
                                    ->reactive(),

                            Select::make('item_id')
                                    ->label(fn (callable $get) =>
                                        $get('type') === 'SERVICE' ? 'Service' : 'Article'
                                    )
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->columnSpan(2)
                                    ->options(function (callable $get) {

                                        if ($get('type') === 'SERVICE') {
                                            return \App\Models\Service::with('type_service')
                                                ->get()
                                                ->mapWithKeys(fn ($s) => [
                                                    $s->id => "{$s->type_service?->nom} - {$s->designation} ({$s->prix} XOF)"
                                                ])
                                                ->toArray();
                                           
                                        }

                                        return \App\Models\StockAgence::where('agence_id', $get('../../agence_id'))
                                            ->with(['article.categorieArticle', 'article.couleur', 'article.taille'])
                                            ->get()
                                            ->mapWithKeys(fn ($r) => [
                                                $r->article_id =>
                                                    "{$r->article->reference} - {$r->article->nom} - {$r->article->categorieArticle?->nom_categorie} - {$r->article->couleur?->nom} - {$r->article->taille?->taille} ({$r->article->prix_vente} XOF)"
                                            ])
                                            ->toArray();
                                          
                                    })
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, callable $set, callable $get)  {

                                        if (! $state) return;

                                        if ($get('type') === 'SERVICE') {
                                            $service = \App\Models\Service::find($state);
                                            $prix = $service?->prix ?? 0;
                                            $set('stock', null);
                                             $set('service_id', $state);
                                            $set('article_id', null);
                                        } else {
                                            $stockAgence = \App\Models\StockAgence::with('article')
                                                ->where('article_id', $state)
                                                ->where('agence_id', $get('../../agence_id'))
                                                ->first();

                                            $prix = $stockAgence?->article?->prix_vente ?? 0;
                                            $set('stock', $stockAgence?->stock ?? 0);
                                              $set('article_id', $state);
                                            $set('service_id', null);
                                        }

                                        $set('prix_unitaire', $prix);

                                       self::calculTotaux($state, $set, $get);
                                    }),


                            // Select::make('article_id')
                            //     ->label('Article')
                            //     ->required()
                            //     ->searchable()
                            //     ->reactive()
                            //     ->live()
                            //     ->preload()
                            //     ->options(function (callable $get) {
                            //         $agenceId = $get('../../agence_id'); // remonte hors du repeater si nécessaire

                            //         return \App\Models\StockAgence::where('agence_id', $agenceId)
                            //             ->with(['article.couleur', 'article.taille'])
                            //             ->get()
                            //             ->mapWithKeys(fn ($record) => [
                            //                 $record->article_id => "{$record->article->nom} -{$record->article->reference} - {$record->article->nom_categorie?->nom_categorie} - {$record->article->couleur?->nom} - {$record->article->taille?->taille} ({$record->article->prix_vente} XOF)"
                            //             ])
                            //             ->all();
                            //     })
                            //     ->getSearchResultsUsing(function (string $search, callable $get): array {
                            //             $agenceId = $get('../../agence_id');

                            //             return \App\Models\StockAgence::where('agence_id', $agenceId)
                            //                 ->whereHas('article', fn ($query) =>
                            //                     $query->where('reference', 'like', "%{$search}%")
                            //                         // ->orWhere('reference', 'like', "%{$search}%")
                            //                         ->orWhere('nom', 'like', "%{$search}%")
                            //                 )
                            //                 ->with(['article.couleur', 'article.taille'])
                            //                 ->get()
                            //                 ->mapWithKeys(fn ($record) => [
                            //                     $record->article->article_id  => "{$record->article->reference} - {$record->article->nom} - {$record->article->categorieArticle?->nom_categorie} - {$record->article->couleur?->nom} - {$record->article->taille?->taille} ({$record->article->prix_vente} XOF)"
                            //                 ])
                            //                 ->all();
                            //         })

                            //         ->getOptionLabelFromRecordUsing(fn (Article $record) => 
                            //             "{$record->reference} - {$record->nom} - {$record->categorieArticle?->nom_categorie} -  {$record->couleur?->nom} - {$record->taille?->taille} ({$record->prix_vente} XOF)")
                            //         ->afterStateUpdated(function ($state, callable $set, callable $get) {
                            //                   $produit = StockAgence::where('article_id', $state)->first();
                            //                     $stock = $produit?->stock ?? 0;
                            //                     $prix = $produit?->article?->prix_vente ?? 0;
                            //                     $qte = floatval($get('quantite') ?? 0);
                            //                     $total = $qte * $prix;
                            //                     $set('stock', $stock);
                            //                     $set('prix_unitaire', $prix);
                            //                     $set('montant', $total);

                            //                       self::calculTotaux($state, $set, $get);

                            //                 }),
                            Hidden::make('stock'),
                            Hidden::make('article_id'),
                            Hidden::make('service_id'),
                            Hidden::make('agence_id')
                                ->default(fn () => Auth::user()->agence_id),
                            Hidden::make('user_id')
                                ->default(fn () => Auth::id()),
                            Hidden::make('entreprise_id')
                                ->default(fn () => Auth::user()->entreprise_id),

                            TextInput::make('quantite')
                                    ->numeric()
                                    ->default(0)
                                     ->columnSpan(1)
                                    ->live(onBlur: true)
                                    // ->reactive()
                                    ->minValue(1)
                                    ->maxValue(fn (callable $get) => $get('stock')) 
                                    ->required()
                                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                        $prix = floatval($get('prix_unitaire') ?? 0);
                                        $set('montant', $state * $prix);
                                          self::calculTotaux($state, $set, $get);
                                    }),


                           TextInput::make('prix_unitaire')
                                ->numeric()
                                ->live()
                                ->reactive()
                                ->readOnly()
                                ->required()
                                 ->columnSpan(1)
                                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                    $qte = floatval($get('quantite') ?? 0);
                                    $set('montant', $qte * $state);
                                      self::calculTotaux($state, $set, $get);
                                }),


                            TextInput::make('montant')
                                ->numeric()
                                ->required()
                                ->readOnly()
                                ->reactive()
                                 ->live(),
                        ])
                        ->columns(4)
                        ->columnSpanFull()
                        ->live()
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set, callable $get) {
                             $details = $get('detailProformas') ?? [];

                            $totalBrut = collect($details)->sum(fn ($item) => floatval($item['quantite'] ?? 0) * floatval($item['prix_unitaire'] ?? 0));
                            $set('montant_brut', round($totalBrut, 2));


                            self::calculTotaux($state, $set, $get);
                        }),
                 ]),
                Step::make('INFORMATION MONTANT')
                    ->schema([
                    Section::make('montant')
                        ->schema([
                            TextInput::make('montant_brut')
                                ->label('Montant Brut')
                                ->numeric()
                                ->readOnly()
                                ->reactive()
                                ->live()
                                ->default(0),
                            TextInput::make('remise')
                                ->label('Remise')
                                ->numeric()
                                ->default(0)
                                 ->reactive()
                                ->live(onBlur: true)
                                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                    self::calculTotaux($state, $set, $get);
                                    }),
                            TextInput::make('montant_hors_taxe')
                                ->label('Montant Hors Taxe')
                                ->numeric()
                                ->readOnly()
                                ->default(0)
                                 ->reactive()
                                ->live(),
                            Select::make('tva')
                                ->options([
                                        '0' => '0%',
                                        '0.18' => '18%',
                                    ])
                                ->label('TVA')
                                ->default(0)
                                ->reactive()
                                 ->live()
                                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                    self::calculTotaux($state, $set, $get);
                                    }),
                            TextInput::make('montant_ttc')
                                ->label('Montant TTC')
                                ->numeric()
                                ->readOnly()
                                 ->reactive()
                                ->live()
                                ->default(0),   
        
                        ]) ->columns(2)->columnSpanFull()
                        ->live()
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set, callable $get) {
                             $details = $get('detailProformas') ?? [];

                            $totalBrut = collect($details)->sum(fn ($item) => floatval($item['quantite'] ?? 0) * floatval($item['prix_unitaire'] ?? 0));
                            $set('montant_brut', round($totalBrut, 2));


                            self::calculTotaux($state, $set, $get);
                        }),
                ]),
                ])->columnSpanFull(),
            ]);
    }

public static function calculTotaux($state, callable $set, callable $get)
{
    // Total brut = somme des montants des lignes de vente
     $details = $get('detailProformas') ?? [];
    $totalBrut = collect($details)->sum(fn ($item) => floatval($item['quantite'] ?? 0) * floatval($item['prix_unitaire'] ?? 0));
    $set('montant_brut', round($totalBrut, 2));
    // Remise
    $remise = floatval($get('remise') ?? 0);
    $totalHT = $totalBrut - $remise;
    $set('montant_hors_taxe', round($totalHT, 2));

    // TVA
    $tva = floatval($get('tva') ?? 0);
    $totalTTC = $totalHT + ($totalHT * $tva);
    $set('montant_ttc', round($totalTTC, 2));

    
}

}
