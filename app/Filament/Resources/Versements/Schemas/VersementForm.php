<?php

namespace App\Filament\Resources\Versements\Schemas;

use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

class VersementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('PAIEMENT')
                         ->schema([
                            Select::make('vente_id')
                                ->label('Référence Vente')
                                ->relationship('vente', 'reference')
                                ->searchable()
                                ->required()
                                 ->preload()
                                ->reactive()
                                ->afterStateUpdated(function ($state, callable $set) {
                                    $vente = \App\Models\Vente::find($state);
                                if (! $vente) return;
                                $set('solde', $vente->solde);
                                $set('agence_id', $vente->agence_id);
                                }),
                           TextInput::make('solde')
                                ->label('Solde')
                                ->numeric()
                                ->readOnly(),
                           TextInput::make('montant')
                                ->label('Montant')
                                ->numeric(),
                            Select::make('mode_paiement')
                                ->label('Mode de Paiement')
                                ->columnSpan(1)
                                ->options([
                                    'Especes' => 'Espèces',
                                    'Recouvrement' => 'Recouvrement',
                                    'Mobile Money' => 'Mobile Money',
                                    'Wave' => 'Wave',
                                    'Virement Bancaire' => 'Virement Bancaire',
                                    'Cheque' => 'Chèque',
                                    'Autre' => 'Autre',
                                ])
                                ->default('Especes'),
                            Select::make('caisse_id')
                            
                                    ->relationship(
                                    name: 'caisse',
                                    titleAttribute: 'nom',
                                    modifyQueryUsing: fn ($query) => $query->where('agence_id', Auth::user()->employe?->agence_id)
                                )
                                // ->default(fn (callable $get) => $get('agence'))
                                ->default(fn () => Auth::user()->employe?->agence_id)
                                ->label('Caisse')
                                ->required()
                                    ->preload(),
                            Textarea::make('detail')
                                ->label('Detail Versement')
                                 ->columnSpan(2),
                            Hidden::make('agence_id')
                                // ->default(fn () => Auth::user()->agence_id)
                                ,
                            Hidden::make('entreprise_id')
                                ->default(fn () => Auth::user()->entreprise_id),
                            Hidden::make('user_id')
                                ->default(fn () => Auth::id()),
                        
                    ])
                     ->columnSpan(4)
                    ->columnSpanFull(),
            ]);
    }
}
