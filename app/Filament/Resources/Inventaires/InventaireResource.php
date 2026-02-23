<?php

namespace App\Filament\Resources\Inventaires;

use App\Filament\Resources\DetailInventaires\DetailInventaireResource;
use App\Filament\Resources\Inventaires\Pages\ManageInventaires;
use App\Models\Article;
use App\Models\Inventaire;
use App\Models\StockAgence;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use UnitEnum;

class InventaireResource extends Resource
{
    protected static ?string $model = Inventaire::class;

    protected static string | UnitEnum | null $navigationGroup = 'GESTION INVENTAIRE';
    protected static ?int $navigationSort = 1;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'reference';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('agence_id')
                    ->relationship('agence', 'nom')
                    ->required()
                    ->reactive()
                    ->default(fn () => Auth::user()->employe?->agence_id)
                    ->rules([
                        fn () => function ($attribute, $value, $fail) {

                            $exists = \App\Models\Inventaire::where('agence_id', $value)
                                            ->where('statut', 'EN COURS')
                                            ->exists();

                            if ($exists) {
                                $fail('Un inventaire est en cours pour cette agence.');
                                    Notification::make() 
                                            ->title('Inventaire en cours') 
                                            ->body('Veuillez terminer l’inventaire existant avant d’en créer un nouveau.') 
                                            ->danger() 
                                            ->send();
                            }
                        }
                    ]),

                DateTimePicker::make('date_operation')
                    ->required()
                    ->default(fn () => Carbon::now()),
                Select::make('statut')
                    ->options([ "EN COURS"=>"EN COURS",])
                    ->default('EN COURS'),
                Hidden::make('user_id')->default(fn () => Auth::id()),
                Hidden::make('entreprise_id')
                    ->default(fn () => Auth::user()->entreprise_id),
                // Hidden::make('agence_id')
                //     ->default(fn () => Auth::user()->employe?->agence_id),
                
                // Repeater::make('detailInvenatire')
                //      ->label("Détails Inventaire Agence")
                //      ->relationship('detailInvenatire')
                //     ->schema([
                //        Select::make('article_id')
                //                 ->label('Article')
                //                 ->required()
                //                 ->searchable()
                //                 ->preload()
                //                 ->columnSpan(3)
                //                 ->live(onBlur:true)
                //                 ->options(function (callable $get, $state) {

                //                     $agenceId = Auth::user()->employe?->agence_id;

                //                     $details = collect($get('../../detailInvenatire') ?? []);

                //                     $selectedArticles = $details
                //                         ->pluck('article_id')
                //                         ->filter()
                //                         ->toArray();

                //                     $selectedArticles = array_diff($selectedArticles, [$state]);
                //                     return \App\Models\StockAgence::query()
                //                         ->where('agence_id', $agenceId)
                //                         ->when(
                //                             count($selectedArticles) > 0,
                //                             fn ($query) => $query->whereNotIn('article_id', $selectedArticles)
                //                         )
                //                         ->with([
                //                             'article.categorieArticle',
                //                             'article.couleur',
                //                             'article.taille',
                //                         ])
                //                         ->get()
                //                         ->mapWithKeys(function ($stock) {

                //                             $article = $stock->article;

                //                             if (! $article) {
                //                                 return [];
                //                             }

                //                             return [
                //                                 $stock->article_id =>
                //                                     "{$article->reference} - {$article->nom} - "
                //                                     . ($article->categorieArticle?->nom_categorie ?? '-')
                //                                     . " - "
                //                                     . ($article->couleur?->nom ?? '-')
                //                                     . " - "
                //                                     . ($article->taille?->taille ?? '-')
                //                                     . " ({$article->prix_vente} XOF)"
                //                             ];
                //                         })
                //                         ->toArray();
                //                 })

                //             ->afterStateUpdated(function ($state, callable $set) {
                                
                //                 $stock = StockAgence::where('article_id', $state)
                                
                //                         ->where('agence_id', Auth::user()->employe?->agence_id)
                //                         ->value('stock') ?? 0;
                //                 $set('stock_theorique', $stock);
                //             }),

                //         TextInput::make('stock_theorique')
                //             ->readOnly()
                //             ->numeric(),

                //         TextInput::make('stock_physique')
                //             ->numeric()
                //             ->required()
                //             ->live(onBlur: true)
                //             ->afterStateUpdated(function ($state, callable $set, callable $get) {

                //                 $ecart = $state - ($get('stock_theorique') ?? 0);
                //                 $set('ecart', $ecart);
                //             }),

                //         TextInput::make('ecart')
                //             ->readOnly()
                //             ->numeric(),
                //             ])
                //             ->columns(6)
                //             ->createItemButtonLabel('Ajouter un article')
                //             ->columnSpanFull(),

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
                TextEntry::make('statut'),
                TextEntry::make('user.name')
                    ->label('Opérateur')
                    ->placeholder('-'),
                TextEntry::make('agence_id')
                    ->label('Agence'),
                TextEntry::make('entreprise_id')
                    ->label('Entreprise')
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                RepeatableEntry::make('detailInventaire')
                    ->label("Détails Transfert")
                    ->columnSpanFull()
                     ->table([
                            TableColumn::make('ARTICLE'),
                            TableColumn::make('STOCK THEORIQUE'),
                            TableColumn::make('TOCK PHYSIQUE'),
                            TableColumn::make('MARGE'),
                        ])
                    ->schema([
                        TextEntry::make('article.nom')->label('Article'),
                        TextEntry::make('stock_theorique')->label('Stock theorique'),
                        TextEntry::make('stock_physique')->label('Stock physique'),
                        TextEntry::make('ecart')->label('Ecart'),
                    ])
                    ->columns(3)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('reference')
            ->columns([
                TextColumn::make('reference')
                    ->searchable(),
                TextColumn::make('date_operation')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('statut')
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label('Opérateur')
                    ->sortable(),
                TextColumn::make('agence.nom')
                    ->label('Agence')
                    ->sortable(),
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
                Action::make('detail')
                        ->label('Détails')
                        ->icon('heroicon-o-calculator')
                        ->url(fn ($record) => DetailInventaireResource::getUrl('index', [
                                'filters[invenatire][value]=' => $record->id,
                            ])
                        ),

                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                // BulkActionGroup::make([  // ]),
                    
                    BulkAction::make('valider_invenatire')
                        ->label('Validation Inventaire')
                        ->icon('heroicon-m-check')
                      ->modalHeading("Vous êtes sur le point de clôturer l'inventaire. Confirmez-vous cette action ?")
                        ->color('success')
                        ->modalWidth(Width::Medium)
                        ->action(function (\Illuminate\Support\Collection $records) {

                            if ($records->isEmpty()) {
                                Notification::make()
                                    ->title('Aucun inventaire sélectionné')
                                    ->warning()
                                    ->send();
                                return;
                            }

                            DB::transaction(function () use ($records) {

                                $ids = $records->pluck('id');

                                \App\Models\Inventaire::whereIn('id', $ids)
                                    ->where('statut', '!=', 'TERMINE')
                                    ->update(['statut' => 'TERMINE']);
                            });

                            Notification::make()
                                ->title('Inventaires validés avec succès')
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
            'index' => ManageInventaires::route('/'),
        ];
    }
}
