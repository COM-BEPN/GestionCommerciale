<?php

namespace App\Filament\Resources\BonCommandes\Schemas;

use App\Models\Article;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;

use Filament\Forms\Components\TextInput;
use function Symfony\Component\Clock\now;
use Filament\Forms\Components\DateTimePicker;

class BonCommandeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
               Select::make('fournisseur_id')
                    ->label('fournisseur')
                    ->relationship('fournisseur', 'nom')
                    ->searchable()
                    ->required()
                      ->preload()
                    ->getSearchResultsUsing(function (string $search) {
                        return \App\Models\Fournisseur::query()
                            ->where('nom', 'like', "%{$search}%")
                            ->orWhere('telephone', 'like', "%{$search}%")
                            ->orWhere('adresse', 'like', "%{$search}%")
                            ->limit(50)
                            ->get()
                            ->mapWithKeys(function ($fournisseur) {
                                return [
                                    $fournisseur->id => "{$fournisseur->nom} ({$fournisseur->telephone} - {$fournisseur->adresse})",
                                ];
                            })
                            ->toArray();
                    })
                    ->getOptionLabelUsing(function ($value): ?string {
                        $fournisseur = \App\Models\Fournisseur::find($value);
                        return $fournisseur
                            ? "{$fournisseur->nom} ({$fournisseur->telephone} - {$fournisseur->adresse})"
                            : null;
                    }),
                // Select::make('agence_id')
                //     ->label('Agence')
                //     ->relationship('agence', 'nom')
                //     ->default(fn () =>Auth::user()->employe?->agence_id )
                //     ->required(),

                DateTimePicker::make('date_commande')
                       ->default(fn () => \Illuminate\Support\Carbon::now())
                       ->required(),

                Hidden::make('user_id')
                    ->default(fn () => Auth::id()),
                Hidden::make('entreprise_id')
                    ->default(fn () => Auth::user()->entreprise_id),

                    ////////////choix produit
                    Repeater::make('detailBonCommande')
                        ->label('Produits commandés')
                        ->relationship('detailBonCommande') // Assure-toi que la relation existe dans le modèle BonCommande
                        ->schema([
                            Select::make('article_id')
                                ->label('Article')
                                ->relationship('article', 'nom')
                                ->required()
                                ->searchable()
                                ->columnSpan(2)
                                ->preload()
                                ->getOptionLabelFromRecordUsing(fn (Article $record) => "{$record->nom}-{$record->reference}-{$record->marque?->nom_marque}-{$record->taille?->taille}-{$record->couleur?->nom} ({$record->prix_vente})"),
                            TextInput::make('quantite')
                                ->label('Quantité Commande')
                                ->numeric()
                                 ->default(1)
                                ->required()
                                ->live(onBlur: true)
                                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                  
                                    $prix = floatval($get('prix_unitaire') ?? 0);
                                        $qteCalcul = $get('qte_recu') ?? $state;
                                        $set('total', $qteCalcul * $prix);
                                        // $set('total', $state * $prix);
                                    self::recalcTotals($state, $set, $get);
                            }),
                            TextInput::make('qte_recu')
                                ->label('Quantité reçu')
                                ->numeric()
                                //->visibleOn(['edit'])
                                ->hiddenOn(['create'])
                                ->live(onBlur: true)                       
                                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                 
                                    $prix = floatval($get('prix_unitaire') ?? 0);
                                    $qteCalcul = $state ?? $get('quantite');
                                    $set('total', $qteCalcul * $prix);
                                   
                                    self::recalcTotals($state, $set, $get);
                            })
                            ,
                            TextInput::make('prix_unitaire')
                                ->label('Prix unitaire')
                                ->numeric()
                                ->default(0.0)
                                ->required()
                                ->reactive()
                                ->live(onBlur: true)
                                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                    $qte = floatval($get('qte_recu') ?? $get('quantite'));
                                    $set('total', $state * $qte);
                                    // Recalcul global
                                self::recalcTotals($state, $set, $get);
                                }),
                            TextInput::make('total')
                                ->label('Total')
                                ->numeric()
                                ->default(0.0)
                                ->readOnly()
                                ->reactive(),
                                
                        ])
                        ->columns(4) // Affiche les 4 champs sur une seule ligne
                        ->createItemButtonLabel('Ajouter un Article')
                        ->columnSpanFull()
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                $details = $get('detailBonCommande') ?? [];

                            $totalBrut = collect($details)->sum(fn ($item) => floatval($item['qte_recu'] ?? $item['quantite']) * floatval($item['prix_unitaire'] ?? 0));
                            $set('total_brut', round($totalBrut, 2));

                            // Recalcul complet
                            self::recalcTotals($state,$set, $get);
                        }),
                    /////Choix produit


                   // ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nom} ({$record->telephone} - {$record->adresse})")
                   
                TextInput::make('total_brut')
                    ->required()
                    ->numeric()
                    ->default(0.0)
                    ->readOnly()
                    ->reactive()
                    ->live(),
                TextInput::make('remise')
                    ->required()
                    ->numeric()
                    ->default(0.0)
                    ->reactive()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        // $totalBrut = floatval($get('total_brut') ?? 0);
                        // $set('total_hors_taxes', round(($totalBrut - $state), 2));
                    self::recalcTotals($state, $set, $get);

                    }),
                TextInput::make('total_hors_taxes')
                    ->required()
                    ->numeric()
                    ->default(0.0)
                    ->readOnly()
                    ->reactive()
                    ->live(),
                Select::make('tva')
                    ->options([
                            '0.0' => '0',
                            '0.18' => '18%',
                        ])
                    ->default('0.0')
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {

                        self::recalcTotals($state, $set, $get);
                    }),
                TextInput::make('total_ttc')
                    ->required()
                    ->numeric()
                    ->default(0.0)
                    ->readOnly()
                    ->reactive()
                    ->live(),
                TextInput::make('avance')
                    ->required()
                    ->numeric()
                    ->default(0.0)
                    ->reactive()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        self::recalcTotals($state, $set, $get);
                            }),
                TextInput::make('solde')
                    ->required()
                    ->numeric()
                    ->default(0.0)
                    ->readOnly()
                    ->reactive()
                    ->live(),
                Textarea::make('remarques')
                    ->columnSpanFull(),

            

            ]);
    }

    // public static function recalcTotals( $state,callable $set, callable $get)
    // {
    //    $details = $get('../../details') ?? [];
    //     $totalBrut = collect($details)->sum(fn ($item) => floatval($item['total'] ?? 0));
    //     $set('../../total_brut', round($totalBrut, 2));

    //     $remise = floatval($get('remise') ?? 0);
    //     $totalHT = $totalBrut - $remise;
    //     $set('../../total_hors_taxes', round($totalHT, 2));

    //     $tva = floatval($get('tva') ?? 0);
    //     $totalTTC = $totalHT + ($totalHT * $tva);
    //     $set('../../total_ttc', round($totalTTC, 2));

    //     $avance = floatval($get('avance') ?? 0);
    //     $set('../../solde', round($totalTTC - $avance, 2));
    // }

    public static function recalcTotals($state, callable $set, callable $get): void
{
    $details = $get('detailBonCommande') ?? [];
    $totalBrut = collect($details)->sum(fn ($item) => floatval($item['qte_recu'] ?? $item['quantite']) * floatval($item['prix_unitaire'] ?? 0));
    $set('total_brut', round($totalBrut, 2));

    $remise = floatval($get('remise') ?? 0);
    $totalHT = $totalBrut - $remise;
    $set('total_hors_taxes', round($totalHT, 2));

    $tva = floatval($get('tva') ?? 0);
    $totalTTC = $totalHT + ($totalHT * $tva);
    $set('total_ttc', round($totalTTC, 2));

    $avance = floatval($get('avance') ?? 0);
    $set('solde', round($totalTTC - $avance, 2));
}

}

