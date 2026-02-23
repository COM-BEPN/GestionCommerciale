<?php

namespace App\Filament\Resources\Ventes\Schemas;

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
use Filament\Forms\Components\Textarea;

class VenteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Step::make('INFORMATION VENTE')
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
                    Hidden::make('user_id')
                        ->default(fn () => Auth::id()),
                    Select::make('client_id')
                        ->label('Client')
                        ->relationship('client', 'nom')
                        ->searchable()
                        ->required()
                        ->preload()
                        ->createOptionForm([
                    Select::make('type_client_id')
                        ->relationship('typeClient', 'designation')
                        ->label('Type Client')
                        ->searchable()
                        ->preload()
                        ->required(),
                    Select::make('condition_commerciale_id')
                        ->relationship('conditionCommerciale', 'designation')
                        ->label('Condition Commerciale')
                        ->searchable()
                        ->preload()
                        ->required(),
                    TextInput::make('nom')
                        ->label("Raison Sociale/Nom Client")
                        ->required(),
                    TextInput::make('numero_fiscale')
                        ->label('Numero Fiscale'),
                    TextInput::make('email')
                        ->label('Email')
                        ->email(),
                    TextInput::make('telephone')
                        ->label('Téléphone')
                        ->required(),
                    TextInput::make('ville'),
                    TextInput::make('adresse'),
                    // TextInput::make('code_client'),
                    Hidden::make('user_id')
                        ->default(fn () => Auth::id()),
                    Hidden::make('entreprise_id')
                        ->default(fn () => Auth::user()->entreprise_id),
                            ])
                        ->createOptionUsing(function (array $data): int {
                            return Client::create($data)->getKey();
                        })
                        ->editOptionForm([
                    Select::make('type_client_id')
                        ->relationship('typeClient', 'designation')
                        ->label('Type Client')
                        ->searchable()
                        ->preload()
                        ->required(),
                    Select::make('condition_commerciale_id')
                        ->relationship('conditionCommerciale', 'designation')
                        ->label('Condition Commerciale')
                        ->searchable()
                        ->preload()
                        ->required(),
                    TextInput::make('nom')
                        ->label("Raison Sociale/Nom Client")
                        ->required(),
                    TextInput::make('numero_fiscale')
                        ->label('Numero Fiscale'),
                    TextInput::make('email')
                        ->label('Email')
                        ->email(),
                    TextInput::make('telephone')
                        ->label('Téléphone')
                        ->required(),
                    TextInput::make('ville'),
                    TextInput::make('adresse'),
                    // TextInput::make('code_client'),
                    Hidden::make('user_id')
                        ->default(fn () => Auth::id()),
                    Hidden::make('entreprise_id')
                        ->default(fn () => Auth::user()->entreprise_id),
                            ])
                            ->updateOptionUsing(function (array $data, Schema $schema) {
                                $schema->getRecord()?->update($data);
                            }),

                    DateTimePicker::make('date_vente')
                        ->columnSpan(1)
                        ->default(now())
                        ->required(),
                    Hidden::make('entreprise_id')
                        ->default(fn () => Auth::user()->entreprise_id),

                          ])->columns(2),

                    Repeater::make('detailVentes')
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
                            //                 $record->article_id => "{$record->article->categorieArticle?->nom_categorie} -{$record->article->reference} - {$record->article->nom} - {$record->article->couleur?->nom} - {$record->article->taille?->taille} ({$record->article->prix_vente} XOF)"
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
                            //                     $record->article->article_id  => "{$record->article->categorieArticle?->nom_categorie} - {$record->article->reference} - {$record->article->nom} - {$record->article->couleur?->nom} - {$record->article->taille?->taille} ({$record->article->prix_vente} XOF)"
                            //                 ])
                            //                 ->all();
                            //         })

                            //         ->getOptionLabelFromRecordUsing(fn (Article $record) => 
                            //             "{$record->nom} - {$record->reference} - {$record->couleur?->nom} - {$record->taille?->taille} ({$record->prix_vente} XOF)")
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

                            // Hidden::make('agence_id')
                            //     ->default(fn () => Auth::user()->agence_id),
                            Hidden::make('article_id'),
                            Hidden::make('service_id'),
                            Hidden::make('user_id')
                                ->default(fn () => Auth::id()),

                            TextInput::make('quantite')
                                    ->numeric()
                                    ->default(0)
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
                             $details = $get('detailVentes') ?? [];

                            $totalBrut = collect($details)->sum(fn ($item) => floatval($item['quantite'] ?? 0) * floatval($item['prix_unitaire'] ?? 0));
                            $set('montant_brut', round($totalBrut, 2));


                            self::calculTotaux($state, $set, $get);
                        }),
                 ]),
                Step::make('INFORMATION VERSEMENT')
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
                            TextInput::make('avance')
                                ->label('Avance')
                                ->numeric()
                                ->readOnly()
                                 ->reactive()
                                ->live()
                                ->default(0)
                                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                    self::calculTotaux($state, $set, $get);
                                    }),
                            TextInput::make('solde')
                                ->label('Solde')
                                ->numeric()
                                ->default(0)
                                ->readOnly()
                                 ->reactive()
                                ->live(),   
        
                        ]) ->columns(2)->columnSpanFull()
                        ->live()
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set, callable $get) {
                             $details = $get('detailVentes') ?? [];

                            $totalBrut = collect($details)->sum(fn ($item) => floatval($item['quantite'] ?? 0) * floatval($item['prix_unitaire'] ?? 0));
                            $set('montant_brut', round($totalBrut, 2));


                            self::calculTotaux($state, $set, $get);
                        }),
                    
                    Section::make('PAIEMENT')
                         ->schema([
                     Repeater::make('versements')
                        ->relationship('versements')
                        ->schema([
                           TextInput::make('montant')
                                ->label('Montant')
                                ->numeric()
                                 ->reactive()
                                ->live(onBlur: true)
                                ->columnSpan(1)
                                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                    self::calculTotaux($state, $set, $get);
                                    }),
                            Select::make('mode_paiement')
                                ->label('Mode de Paiement')
                                ->columnSpan(1)
                                ->options([
                                    'Especes' => 'Espèces',
                                    'Mobile Money' => 'Mobile Money',
                                    'Wave' => 'Wave',
                                    'Virement Bancaire' => 'Virement Bancaire',
                                    'Cheque' => 'Chèque',
                                    'Autre' => 'Autre',
                                    'Recouvrement' => 'Recouvrement',
                                ])
                                ->default('Especes')
                                 ->reactive()
                                ->live()
                                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                    self::calculTotaux($state, $set, $get);
                                    }),
                            Select::make('caisse_id')
                                     ->relationship('caisse', 'nom')
                                    ->label('Caisse')
                                    ->required()
                                     ->preload()
                                      ->options(function (callable $get) {
                                        $agenceId = $get('../../agence_id'); // ou '../../agence_id' si en dehors du repeater

                                        return \App\Models\Caisse::where('agence_id', $agenceId)
                                            ->pluck('nom', 'id');
                                    }),
                            Textarea::make('detail')
                                 ->label('Detail Versement')
                                 ->columnSpan(2),
                            Hidden::make('agence_id')
                                ->default(
                                   function (callable $get) {
                                        $agenceId = $get('../../agence_id'); // ou '../../agence_id' si en dehors du repeater
                                      return \App\Models\Agence::find($agenceId)?->id;
                                    }
                                )->reactive(),
                            Hidden::make('user_id')
                                ->default(Auth::id()),
                            Hidden::make('entreprise_id')
                                ->default(fn () => Auth::user()->entreprise_id),
                            Hidden::make('user_id')
                                ->default(fn () => Auth::id()),
                                
                    ])
                     ->columnSpan(3)
                      ->addActionLabel('Ajouter un versement')
                      ->live()
                        ->reactive()
                        ->default([]) // ← important pour éviter les erreurs si vide
                         ->dehydrated(true)
                        ->afterStateUpdated(function ($state, callable $set, callable $get) {
                            self::calculTotaux($state, $set, $get);
                        }),
                    ])->columnSpanFull()
                 
               
                ]),
                ])->columnSpanFull(),
            ]);
    }

public static function calculTotaux($state, callable $set, callable $get)
{
    // Total brut = somme des montants des lignes de vente
     $details = $get('detailVentes') ?? [];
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

    // Avance = somme des versements
    $versements = $get('versements');
    $avance = collect($versements)
        ->pluck('montant')
        ->filter(fn($v) => is_numeric($v))
        ->map(fn($v) => floatval($v))
        ->sum();
    $set('avance', round($avance, 2));

    // Solde = TTC - avance
    $set('solde', round($totalTTC - $avance, 2));
}




}
