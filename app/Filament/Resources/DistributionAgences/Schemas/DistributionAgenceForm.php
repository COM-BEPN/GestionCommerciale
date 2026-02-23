<?php

namespace App\Filament\Resources\DistributionAgences\Schemas;

use App\Models\Article;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;

class DistributionAgenceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('agence_id')
                    ->label('Agence')
                    ->relationship('agence', 'nom')
                    ->required(),

                DateTimePicker::make('date_operation')
                    ->required()
                    ->default(now()),

                Hidden::make('user_id')->default(fn () => Auth::id()),
                Hidden::make('entreprise_id')
                    ->default(fn () => Auth::user()->entreprise_id),

                Repeater::make('detailDistribution')
                    ->label("Détails Distribution Agence")
                     ->relationship('detailDistribution')
                    ->schema([
                        Select::make('article_id')
                            ->label('Article')
                            ->relationship('article', 'nom')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->live(onBlur: true)
                            ->getOptionLabelFromRecordUsing(fn (Article $record) => "{$record->nom}-{$record->code_barre}-{$record->marque?->nom}-{$record->taille?->nom}-{$record->couleur?->nom} ({$record->prix_vente})")
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                            $article = Article::find($state);
                                            $stock = $article?->stock ?? 0;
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

                        Hidden::make('user_id')->default(fn () => Auth::id()),
                    ])
                     ->columns(3)
                    ->createItemButtonLabel('Ajouter un article')
                    ->columnSpanFull(),
            ]);
    }
}
