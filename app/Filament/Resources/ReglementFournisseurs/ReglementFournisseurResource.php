<?php

namespace App\Filament\Resources\ReglementFournisseurs;

use BackedEnum;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Actions\DeleteAction;
use App\Models\ReglementFournisseur;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Forms\Components\DateTimePicker;
use App\Filament\Resources\ReglementFournisseurs\Pages\ManageReglementFournisseurs;
use App\Models\bonCommande;
use UnitEnum;

class ReglementFournisseurResource extends Resource
{
    protected static ?string $model = ReglementFournisseur::class;

    protected static string | UnitEnum | null $navigationGroup = 'GESTION FACTURE';
    protected static ?int $navigationSort = 5;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'reference';

    public static function form(Schema $schema): Schema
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
                TextInput::make('solde')
                    ->readOnly()
                    ->numeric(),
                Select::make('bon_commande_id')
                    ->label('Bon Commande Client')
                    ->relationship(
                        'bonCommande',
                        'reference',
                       fn ($query, callable $get) => $query 
                       ->where('fournisseur_id', $get('fournisseur_id')) 
                       ->where('valider', 1) 
                       ->where('solde', '!=', 0)
                        )
                    ->searchable()
                    ->preload()
                    ->required()
                    ->reactive()
                    ->getOptionLabelFromRecordUsing(
                        fn (bonCommande $record) =>
                            "{$record->reference} - 'ttc:'{$record->total_ttc} 'solde:'({$record->solde})"
                    )
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                    $cmmd = bonCommande::find($state);
                                        $set('solde', $cmmd->solde);
                                    }),
              
                DateTimePicker::make('date_operation')
                    ->default(fn () => \Illuminate\Support\Carbon::now())
                    ->required(),
                TextInput::make('montant')
                    ->required()
                    ->numeric()
                    ->maxValue(fn (callable $get) => $get('solde'))
                    ->default(0),
               
                Select::make('monyen_paiement')
                    ->label('Moyen de Paiement')
                    ->columnSpan(1)
                    ->options([
                        'Especes' => 'Espèces',
                        'Mobile Money' => 'Mobile Money',
                        'Wave' => 'Wave',
                        'Virement Bancaire' => 'Virement Bancaire',
                        'Cheque' => 'Chèque',
                        'Autre' => 'Autre',
                        
                    ])
                    ->default('Especes'),
                Textarea::make('detail')
                    ->columnSpanFull(),
                Hidden::make('user_id')
                    ->default(fn () => Auth::id()),
                Hidden::make('entreprise_id')
                    ->default(fn () => Auth::user()->entreprise_id),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('reference')
                    ->label('Reference'),
                TextEntry::make('montant')
                    ->numeric(),
                TextEntry::make('monyen_paiement'),
                TextEntry::make('date_operation')
                    ->dateTime(),
                
                TextEntry::make('bonCommande.reference')
                    ->label('Bon Commande'),
                TextEntry::make('fournisseur.nom')
                    ->label('Fournisseur'),
                TextEntry::make('user.name')
                    ->label('Opérateur'),
                TextEntry::make('entreprise.nom')
                    ->label('Entreprise')
                    ->placeholder('-'),
                TextEntry::make('detail')
                    ->placeholder('-')
                    ->columnSpanFull(),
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
            ->recordTitleAttribute('reference')
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('reference')
                    ->sortable(),
                    TextColumn::make('bonCommande.reference')
                        ->label('Bon Commande')
                        ->sortable()
                        ->url(fn (ReglementFournisseur $record): string => route('filament.admin.resources.bon-commandes.view', ['record' => $record->bon_commande_id]))
                     ->openUrlInNewTab(),
                TextColumn::make('montant')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('monyen_paiement')
                    ->searchable(),
                TextColumn::make('date_operation')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('fournisseur.nom')
                    ->label('Fournisseur')
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Opérateur')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('entreprise_id')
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
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageReglementFournisseurs::route('/'),
        ];
    }
}
