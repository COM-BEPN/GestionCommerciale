<?php

namespace App\Filament\Resources\DetailInventaires;

use UnitEnum;
use BackedEnum;
use App\Models\Article;
use Filament\Tables\Table;
use App\Models\StockAgence;
use Filament\Schemas\Schema;
use App\Models\DetailInventaire;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Actions\DeleteAction;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Tables\Filters\SelectFilter;
use Filament\Infolists\Components\TextEntry;
use Filament\Tables\Columns\TextInputColumn;
use App\Filament\Resources\DetailInventaires\Pages\ManageDetailInventaires;
use Filament\Tables\Columns\IconColumn;

class DetailInventaireResource extends Resource
{
    protected static ?string $model = DetailInventaire::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | UnitEnum | null $navigationGroup = 'GESTION INVENTAIRE';
    protected static ?int $navigationSort = 2;
    protected static ?string $recordTitleAttribute = 'article.nom';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                ->schema([
                Select::make('inventaire_id')
                    ->relationship('inventaire', 'reference')
                    ->required()
                    ->disabled()
                    ->dehydrated()
                    ->default(function () {
                         return \App\Models\Inventaire::where('agence_id', Auth::user()->employe?->agence_id)
                                                        ->where('statut', 'EN COURS')
                                                        ->value('id');
                    })
                    ->options(function (callable $get, $state) {
                         return \App\Models\Inventaire::where('agence_id', Auth::user()->employe?->agence_id)
                                                        ->pluck('reference', 'id');
                    }),
                ]),
                Section::make()
                        ->schema([
                Select::make('article_id')
                    ->label('Article')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->columnSpan(3)
                    ->live(onBlur:true)
                    ->options(function (callable $get, $state) {

                        $agenceId = Auth::user()->employe?->agence_id;


                        return \App\Models\Article::query()
                            // ->where('agence_id', $agenceId)
                            ->with([
                                'categorieArticle',
                                'couleur',
                                'taille',
                            ])
                            ->get()
                            ->mapWithKeys(function ($stock) {

                                $article = $stock;

                                if (! $article) {
                                    return [];
                                }

                                return [
                                    $stock->id =>
                                        "{$article->reference} - {$article->nom} - "
                                        . ($article->categorieArticle?->nom_categorie ?? '-')
                                        . " - "
                                        . ($article->couleur?->nom ?? '-')
                                        . " - "
                                        . ($article->taille?->taille ?? '-')
                                        . " ({$article->prix_vente} XOF)"
                                ];
                            })
                            ->toArray();
                    })
                    ->unique(
                            table: 'detail_inventaires',
                            ignoreRecord: true,
                            modifyRuleUsing: fn ($rule, $get) =>
                                $rule->where('inventaire_id', $get('inventaire_id'))
                        )

                ->afterStateUpdated(function ($state, callable $set) {
                    
                    // $stock = Article::where('id', $state)
                    //         ->value('stock') ?? 0;
                    // $set('stock_theorique', $stock);
                }),
                Hidden::make('stock_theorique')
                    // ->required()
                    // ->numeric()
                    // ->readOnly()
                    ->default(0),
                TextInput::make('stock_physique')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->live(onBlur:true)
                     ->afterStateUpdated(function ($state, callable $set) {
                   
                    $set('ecart', $state);
                }),
                TextInput::make('ecart')
                    ->readOnly()
                    ->numeric()
                    ->default(0),
                Hidden::make('user_id')->default(fn () => Auth::id()),
                Hidden::make('entreprise_id')
                    ->default(fn () => Auth::user()->entreprise_id),
                Hidden::make('agence_id')
                    ->default(fn () => Auth::user()->employe?->agence_id),
             ]) 
              ->columnSpanFull()
             ->columns(5)
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('inventaire.reference')
                    ->label('Reference'),
                TextEntry::make('article.nom')
                    ->label('Article'),
                TextEntry::make('stock_theorique')
                    ->numeric(),
                TextEntry::make('stock_physique')
                    ->numeric(),
                TextEntry::make('ecart')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('article')
            ->columns([
              TextColumn::make('inventaire.reference')
                ->sortable(),
              TextColumn::make('article.nom')
                ->label('Article')
                ->sortable()
                ->searchable(query: function ($query, $search) {
                    return $query->whereHas('article', function ($q) use ($search) {
                        $q->where('nom', 'like', "%{$search}%")
                        ->orWhere('reference', 'like', "%{$search}%")
                        ->orWhereHas('categorieArticle', fn ($cat) =>
                            $cat->where('nom_categorie', 'like', "%{$search}%")
                        )
                        ->orWhereHas('couleur', fn ($c) =>
                            $c->where('nom', 'like', "%{$search}%")
                        )
                        ->orWhereHas('taille', fn ($t) =>
                            $t->where('taille', 'like', "%{$search}%")
                        );
                    });
                }),
                TextColumn::make('article.categorieArticle.nom_categorie')
                    ->label('Categorie')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('article.marque.nom_marque')
                    ->label('Marque')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('article.taille.taille')
                    ->label('Taille')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('article.couleur.nom')
                    ->label('Couleur')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('stock_theorique')
                    ->numeric()
                    ->sortable(),
               TextInputColumn::make('stock_physique') 
                    ->label('Qté physique') 
                    ->rules(['required','integer','min:0']),
                    //  ->afterStateUpdated(function ($record, $state) {

                    //     $record->update([
                    //         'stock_physique' => $state,
                    //         'ecart' => $state - $record->stock_theorique,
                    //         'etat'=>1,
                    //     ]);

                    // }),
                TextColumn::make('ecart') ->label('Écart')
                        ->color(fn ($state) => 
                                $state < 0 ? 'danger' : ($state > 0 ? 'warning' : 'success')
                             )
                        ->sortable(),
                TextColumn::make('etat')
                       ->formatStateUsing(fn (string $state): string => match ($state) { 
                        '0' => 'Non compté',
                        '1' => 'Compté', }) 
                       ->badge() 
                       ->colors([ 
                        'danger' => fn ($state)=> $state == 0,
                        'success' =>  fn ($state)=> $state == 1,
                        ]),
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
                SelectFilter::make('invenatire') 
                ->relationship('inventaire', 'reference') ->label('Invenatire'),
                SelectFilter::make('marque') 
                ->relationship('article.marque', 'nom_marque') ->label('Marque'),
                SelectFilter::make('categorie') 
                ->relationship('article.categorieArticle', 'nom_categorie') ->label('Catégorie'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageDetailInventaires::route('/'),
        ];
    }
}
