<?php

namespace App\Filament\Resources\TransfertAgences;

use BackedEnum;
use Carbon\Carbon;
use App\Models\Agence;
use App\Models\Article;
use Filament\Tables\Table;
use App\Models\StockAgence;
use Filament\Schemas\Schema;
use App\Models\TransfertAgence;
use Filament\Actions\BulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Support\Enums\Width;
use Filament\Actions\DeleteAction;
use Illuminate\Support\Facades\DB;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Repeater;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Illuminate\Database\Eloquent\Collection;
use Filament\Forms\Components\DateTimePicker;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;
use App\Filament\Resources\TransfertAgences\Pages\ManageTransfertAgences;
use UnitEnum;


class TransfertAgenceResource extends Resource
{
    protected static ?string $model = TransfertAgence::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | UnitEnum | null $navigationGroup = 'GESTION AGENCES';
    protected static ?int $navigationSort = 2;
    protected static ?string $recordTitleAttribute = 'reference';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('agence_reception')
                    ->label('Agence')
                    // ->relationship('agenceReception', 'nom')
                     ->relationship(
                                    'agenceReception',
                                    'nom',
                                    fn ($query, callable $get) =>$query
                                    ->where('id','!=', $get('agence_id'))
                                )
                    
                    ->required()
                    ->searchable() 
                    ->preload()
                    ->reactive(),
                 Select::make('statut')
                    ->options([
                        "TRANSFERE"=>"TRANSFERE",
                        "RECEPTIONNE"=>"RECEPTIONNE",
                        "REFUSE"=>"REFUSE",
                    ])
                    ->default('TRANSFERE'),
                DateTimePicker::make('date_operation')
                    ->required()
                    ->default(fn () => \Illuminate\Support\Carbon::now()),
                Hidden::make('user_id')->default(fn () => Auth::id()),
                Hidden::make('entreprise_id')
                    ->default(fn () => Auth::user()->entreprise_id),
                Hidden::make('agence_id')
                    ->default(fn () => Auth::user()->employe?->agence_id),

                Repeater::make('detailTransfertAgence')
                    ->label("Détails Tranfert Agence")
                     ->relationship('detailTransfertAgence')
                    ->schema([
                        Select::make('article_id')
                            ->label('Article')
                            ->relationship('article', 'nom')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->columnSpan(2)
                            ->live(onBlur: true)
                             ->options(function (callable $get) {

                                      

                                        return \App\Models\StockAgence::where('agence_id', $get('../../agence_id'))
                                            ->with(['article.categorieArticle', 'article.couleur', 'article.taille'])
                                            ->get()
                                            ->mapWithKeys(fn ($r) => [
                                                $r->article_id =>
                                                    "{$r->article->reference} - {$r->article->nom} - {$r->article->categorieArticle?->nom_categorie} - {$r->article->couleur?->nom} - {$r->article->taille?->taille} ({$r->article->prix_vente} XOF)"
                                            ])
                                            ->toArray();
                                          
                                    })
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                $stockAgence = \App\Models\StockAgence::with('article')
                                    ->where('article_id', $state)
                                    ->where('agence_id', $get('../../agence_id'))
                                    ->first();
                                           
                                            $stock = $stockAgence?->stock ?? 0;
                                            $set('stock', $stock);


                                        }),
                        TextInput::make('stock')
                            ->readOnly(),
                        TextInput::make('quantite')
                            ->label('Quantité')
                            ->required()
                            ->numeric()
                            ->default(1)
                            ->minValue(1)
                            ->maxValue(fn (callable $get) => $get('stock'))   
                            ->live(onBlur: true),
                    ])
                     ->columns(4)
                    ->createItemButtonLabel('Ajouter un article')
                    ->columnSpanFull(),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
         
            ->components([
                TextEntry::make('reference')
                    ->placeholder('-'),
                
                TextEntry::make('date_operation')
                    ->dateTime(),
                TextEntry::make('agence.nom')
                    ->label('Agence Transfert'),
                TextEntry::make('user.name')
                    ->label('Opérateur'),
                TextEntry::make('date_reception')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('statut'),
                TextEntry::make('agenceReception.nom')
                    ->label('Agence De Réception')
                    ->placeholder('-'),
                TextEntry::make('userReception.nom')
                    ->label('Opérateur Réceptionneur')
                    ->placeholder('-'),
                TextEntry::make('entreprise.nom')
                    ->label('Entreprise')
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                RepeatableEntry::make('detailTransfertAgence')
                    ->label("Détails Transfert")
                    ->columnSpanFull()
                     ->table([
                            TableColumn::make('ARTICLE'),
                            TableColumn::make('QTE TRANSFEREE'),
                            TableColumn::make('QTE RECEPTIONNEE'),
                        ])
                    ->schema([
                        TextEntry::make('article.nom')->label('Article'),
                        TextEntry::make('quantite')->label('Quantité'),
                        TextEntry::make('qte_recu')->label('Quantité'),
                    ])
                    ->columns(3)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('reference')
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('reference')
                    ->searchable(),
            
                TextColumn::make('date_operation')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('agence.nom')
                    ->label('Agence Transfert')
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Opérateur Tranfert')
                    ->sortable()
                     ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('statut')
                    ->searchable()
                    ->badge(),
                IconColumn::make('etat')
                ->label('Etat')
                ->boolean(),
                TextColumn::make('date_reception')
                    ->dateTime()
                    ->sortable()
                     ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('agenceReception.nom')
                    ->label('Agence Réception')
                    ->sortable(),
                TextColumn::make('userReception.nom')
                    ->label('Opérateur Réception')
                    ->sortable()
                     ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('entreprise.nom')
                    ->label('Entreprise')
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
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // DeleteBulkAction::make(),
                ])
                ])
            ->bulkActions([ 
                
                  BulkAction::make('Receptionner_Transfert')
                            ->label('Réceptionner Transfert')
                           ->icon('heroicon-m-arrow-down-tray')
                            ->color('success')
                            // ->modalWidth('full')
                            ->modalHeading('Réceptionner les Articles')
                           //->disabled(fn (Collection $records) => $records->contains(fn ($record) => $record->valider === 0))
                        //    ->tooltip('Vous ne pouvez réceptionner que les bons validés')
                        //    ->hidden(fn (Collection $records) => $records->contains(fn ($record) => $record->valider === 1))

                            ->form([
                        Section::make()
                            ->schema([
                        Select::make('agence_id')
                            ->relationship('agence', 'nom')
                            ->label('Agence Tranfert')
                            ->disabled()
                            ->dehydrated(),
                        Hidden::make('agence_reception_id'),
                        
                        DateTimePicker::make('date_operation')
                            ->readOnly(),
                              ])->columns(2),
                        Repeater::make('detailTransfertAgence')
                            ->label("Détails Tranfert Agence")
                            // ->relationship('detailTransfertAgence')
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
                                    ->label('Quantité')
                                    ->required()
                                    ->readOnly(),
                            TextInput::make('qte_recu')
                                    ->label('Quantité reçu')
                                    ->maxValue(fn (callable $get) => $get('quantite')) 
                                    ->required()
                                    ->reactive(),
                                    
                            ])
                            ->columns(4)
                            ->createItemButtonLabel('Ajouter un article')
                            ->columnSpanFull(),
                                    



                                    ])
                                    ->fillForm(fn (Collection $records) => [ 
                                        'date_operation' => $records->first()?->date_operation,
                                        'agence_id' => $records->first()?->agence_id,
                                        'agence_reception_id' => $records->first()?->agence_reception_id,
                                    
                                        'detailTransfertAgence' => $records->first()?->detailTransfertAgence
                                         ->map(fn ($detail) => [
                                            'article_id' => $detail->article_id,
                                            'quantite' => $detail->quantite,
                                            'qte_recu' => ($detail->qte_recu && $detail->qte_recu > 0) ? $detail->qte_recu : $detail->quantite,
                                            ])->toArray(),
                                         ])
                                   ->action(function (Collection $records, array $data) {
                                       DB::transaction(function () use ($records, $data) {
                                           
                                           foreach ($records as $record) {
                                            if($record->etat ==1){
                                              return;
                                            }

                                            foreach ($data['detailTransfertAgence']  as $detail) {
                                                
                                               // dd('article', $detail);
                                    $record->detailTransfertAgence()
                                        ->update( ['article_id' => $detail['article_id']],
                                                  [ 'qte_recu' => $detail['qte_recu'],] );

                                  $detailModel = $record->detailTransfertAgence()
                                                    ->where('article_id', $detail['article_id'])
                                                    ->first();
                                    $ancienneQte = $detailModel->qte_recu ?? 0;
                                    $nouvelleQte = $detail['qte_recu'];
                                    $diff = $nouvelleQte - $ancienneQte;

                                    // Mise à jour détail
                                    $detailModel->update([
                                        'qte_recu' => $nouvelleQte,
                                    ]);
                                    if($diff != 0) {
                                    $stockAgence = StockAgence::firstOrCreate(
                                        [
                                            'agence_id' =>  $record->agence_reception_id,
                                            'article_id' => $detail['article_id'],
                                        ],
                                        [
                                            'stock' => 0,
                                            'stock_alerte' => 0,
                                            'user_id' => Auth::id(),
                                            'entreprise_id' => $record->entreprise_id,
                                        ]
                                    );

                                    if ($diff > 0) {
                                        $stockAgence->increment('stock', $diff);
                                    } else {
                                        $stockAgence->decrement('stock', abs($diff));
                                    }
                                }

                                }
                                $receptionCorrect = $record->detailTransfertAgence()
                                                ->whereColumn('quantite', '!=', 'qte_recu')
                                                ->doesntExist();
                            $record->update([
                                'etat' =>  $receptionCorrect ? 1 : 0,
                                'statut' =>  $receptionCorrect ? "VALIDE" : "RECEPTION PARTIELLE",
                                'date_reception' => Carbon::now(),
                                'user_reception_id' => Auth::id(),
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

    public static function getPages(): array
    {
        return [
            'index' => ManageTransfertAgences::route('/'),
        ];
    }
}
