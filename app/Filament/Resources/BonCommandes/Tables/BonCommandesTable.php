<?php

namespace App\Filament\Resources\BonCommandes\Tables;

use App\Models\Article;
use Filament\Tables\Table;
use Filament\Actions\BulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Illuminate\Database\Eloquent\Collection;
use Filament\Forms\Components\DateTimePicker;
use App\Filament\Resources\BonCommandes\Pages\EditBonCommande;
use App\Filament\Resources\BonCommandes\Schemas\BonCommandeForm;
use App\Models\DetailBonCommande;

class BonCommandesTable
{
    public static function configure(Table $table): Table
    {
        return $table
                ->defaultSort('date_commande', 'desc')
            ->columns([
                TextColumn::make('date_commande')
                    ->label('Date Opération')
                    ->date('j M, Y')
                    ->sortable(),
                TextColumn::make('reference')
                    ->searchable(),
                TextColumn::make('fournisseur.nom')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('total_brut')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('remise')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('total_hors_taxes')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('tva')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('total_ttc')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('avance')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('solde')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('valider')
                   ->boolean(),
                IconColumn::make('receptionner')
                   ->boolean(),
                TextColumn::make('statut')
                    ->searchable()
                    ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'Approvisionné' => 'success',
                    'Partiellement Approvisionné' => 'primary',
                    'en attente' => 'danger',
                }),
                TextColumn::make('user.name')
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
                ]),
            ])
             ->bulkActions([ 
                BulkAction::make("Valider Bon Commande Client")
                        ->icon('heroicon-o-check')
                        ->color('success')
                        ->requiresConfirmation()
                       ->hidden(fn (Collection $records) => $records->contains(fn ($record) => $record->valider == 1))

                       ->action(function ($records) {
                          $validatedCount = 0;
                          $skippedCount = 0;
                          $idsValide = $records
                            ->where('valider', 0)
                            ->pluck('id');

                        $validatedCount = $idsValide->count();
                        $skippedCount = $records->count() - $validatedCount;
                        //dd('skip',$skippedCount,'valide', $validatedCount );
                        if ($validatedCount > 0) {
                            \App\Models\bonCommande::whereIn('id', $idsValide)
                                ->update(['valider' => 1, 'user_valider' => Auth::id()]);
                        }

                Notification::make()
                    ->title('Validation terminée')
                    ->body(
                        "{$validatedCount} validée(s) | {$skippedCount} ignorée(s)"
                    )
                    ->success()
                    ->send();
                    }),
                      
                    

                  BulkAction::make('ReceptionnerArticle')
                            ->label('Receptionner les Articles')
                            ->icon('heroicon-m-arrow-down-tray')
                            ->color('info')
                            ->modalHeading('Receptionner les Articles')
                           //->disabled(fn (Collection $records) => $records->contains(fn ($record) => $record->valider === 0))
                           ->tooltip('Vous ne pouvez réceptionner que les bons validés')
                           ->hidden(fn (Collection $records) => $records->contains(fn ($record) => $record->valider === 1))

                            ->form([
                                 Section::make()
                                        ->schema([
                                Select::make('fournisseur_id')
                                    ->label('Fournisseur')
                                    ->relationship('fournisseur', 'nom')
                                    ->searchable()
                                    ->required(),
                                // Select::make('agence_id')
                                //     ->label('Agence')
                                //     ->relationship('agence', 'nom')
                                //     ->default(fn () =>Auth::user()->employe?->agence_id )
                                //     ->required(),

                                DateTimePicker::make('date_commande')
                                    ->required(),

                                Hidden::make('user_id')
                                    ->default(fn () => Auth::id()),
                                Hidden::make('entreprise_id')
                                    ->default(fn () => Auth::user()->entreprise_id),
                                        ])->columns(2),
                                    ////////////choix produit
                                    Repeater::make('detailBonCommande')
                                        // ->relationship('detailBonCommande')
                                        ->label('Produits commandés')
                                        ->schema([
                                    Select::make('article_id')
                                        ->label('Article')
                                        ->options(
                                            \App\Models\Article::with(['marque', 'taille', 'couleur'])
                                                ->get()
                                                ->mapWithKeys(function ($article) {
                                                    return [
                                                        $article->id =>
                                                            "{$article->nom} - {$article->reference} - " .
                                                            "{$article->marque?->nom_marque} - " .
                                                            "{$article->taille?->taille} - " .
                                                            "{$article->couleur?->nom} " .
                                                            "({$article->prix_vente})"
                                                    ];
                                                })
                                                ->toArray()
                                        )
                                        ->disabled()
                                        ->dehydrated()
                                        ->required()
                                        ->columnSpan(2),

                                            TextInput::make('quantite')
                                                ->label('Quantité Commande')
                                                ->numeric()
                                                ->readOnly()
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
                                                ->required()
                                                ->numeric()
                                                ->live(onBlur: true)                       
                                                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                                
                                                    $prix = floatval($get('prix_unitaire') ?? 0);
                                                    $qteCalcul = $state ?? $get('quantite');
                                                    $set('total', $qteCalcul * $prix);
                                                
                                                    self::recalcTotals($state, $set, $get);
                                            }),
                                            Hidden::make('prix_unitaire')
                                                ->label('Prix unitaire')
                                                // ->numeric()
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
                                            Hidden::make('total')
                                                ->label('Total')
                                                // ->numeric()
                                                ->default(0.0)
                                                // ->readOnly()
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
                                  Section::make()
                                        ->schema([
                                TextInput::make('total_brut')
                                    ->required()
                                    ->numeric()
                                    ->default(0.0)
                                    ->readOnly()
                                    ->reactive()
                                    ->live(),
                                TextInput::make('remise')
                                    ->readOnly()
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
                                    ->readOnly()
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
                                Textarea::make('remarques'),
                                          ])->columns(3),
                            



                                    ])
                                    ->fillForm(fn (Collection $records) => [ 
                                        'fournisseur_id' => $records->first()?->fournisseur_id,
                                        'date_commande' => $records->first()?->date_commande,
                                        'total_brut' => $records->first()?->total_brut,
                                        'remise' => $records->first()?->remise,
                                        'total_hors_taxes' => $records->first()?->total_hors_taxes,
                                        'tva' => $records->first()?->tva,
                                        'total_ttc' => $records->first()?->total_ttc,
                                        'avance' => $records->first()?->avance,
                                        'solde' => $records->first()?->solde,
                                    
                                        'detailBonCommande' => $records->first()?->detailBonCommande
                                         ->map(fn ($detail) => [
                                            'article_id' => $detail->article_id,
                                            'quantite' => $detail->quantite,
                                            'qte_recu' => $detail->qte_recu,
                                            'prix_unitaire'=> $detail->prix_unitaire,
                                            'total' => $detail->total, ]) 
                                            ->toArray(),
                                         ])
                                   ->action(function (Collection $records, array $data) {
                                   
                                    DB::transaction(function () use ($records, $data) {

                                        foreach ($records as $record) {
                                    if($record->valider ==1){
                                         Notification::make()
                                        ->title('Bon de commande déjà receptionné')
                                        ->danger()
                                        ->send();
                                    }

                                            foreach ($data['detailBonCommande']  as $detail) {
                                                
                                               // dd('article', $detail);
                                            $record->detailBonCommande()
                                        ->updateOrCreate( ['article_id' => $detail['article_id']],
                                         [ 
                                            // 'quantite' => $detail['quantite'],
                                            'qte_recu' => $detail['qte_recu'],
                                            // 'prix_unitaire' => $detail['prix_unitaire'],
                                            // 'total' => $detail['total'],
                                             ] );
                                                }
                                             $receptionCorrect = $record->detailBonCommande()
                                                                ->whereColumn('quantite', '!=', 'qte_recu')
                                                                ->doesntExist();
                                            $record->update([
                                                'receptionner' =>  $receptionCorrect ? 1 : 0,
                                                // 'fournisseur_id' => $data['fournisseur_id'],
                                                // 'date_commande' => $data['date_commande'],
                                                'total_brut' => $data['total_brut'],
                                                // 'remise' => $data['remise'],
                                                'total_hors_taxes' => $data['total_hors_taxes'],
                                                // 'tva' => $data['tva'],
                                                'total_ttc' => $data['total_ttc'],
                                                // 'avance' => $data['avance'],
                                                'solde' => $data['solde'],
                                                // 'receptionner' => 1,
                                                'user_receptionner' => Auth::id(),
                                            ]);
                                                }

                                    });

                                    Notification::make()
                                        ->title('Réception effectuée avec succès')
                                        ->success()
                                        ->send();
                                    })

                                    

                    ->deselectRecordsAfterCompletion(),

              DeleteBulkAction::make(),
            ]);
    }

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
