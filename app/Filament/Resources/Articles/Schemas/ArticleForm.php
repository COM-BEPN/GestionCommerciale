<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Radio;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nom')
                ->label('Article')
                ->required(),
                Select::make('categorie_article_id')
                ->relationship('categorieArticle', 'nom_categorie')
                ->searchable()
                ->preload()
                ->label('Categorie Article')
                    ->required(),
                Select::make('marque_id')
                    ->relationship('marque', 'nom_marque')
                    ->label('Marque')
                    ->searchable()
                    ->preload(),
                Select::make('taille_id')
                    ->relationship('taille', 'taille')
                    ->label('Taille')
                    ->searchable()
                    ->preload(),
                Select::make('couleur_id')
                    ->relationship('couleur', 'nom')
                    ->label('Couleur')
                    ->searchable()
                    ->preload(),
                Select::make('entrepot_id')
                    ->relationship('entrepot', 'nom')
                    ->label('Entrepôt')
                    ->searchable()
                    ->preload(),
                TextInput::make('prix_achat')
                    ->numeric(),
                TextInput::make('prix_vente')
                    ->numeric(),
                TextInput::make('stock_minimum')
                    ->required()
                    ->numeric()
                    ->default(0),
                Select::make('type')
                    ->label('Type')
                    ->options([
                        'matières' => 'Matières',
                        'consommables' => 'Consommables',
                    ])
                    ->required(),
                Select::make('unite')
                    ->required()
                    ->options([
                            'kg' => 'Kilogramme (kg)',
                            'g' => 'Gramme (g)',
                            'l' => 'Litre (l)',
                            'ml' => 'Millilitre (ml)',
                            'm' => 'Mètre (m)',
                            'cm' => 'Centimètre (cm)',
                            'piece' => 'Pièce',
                            'unite' => 'Unité',
                        ])
                    ->default('unite'),
                Radio::make('stockable')
                    ->label('Produit Stockable?')
                    ->boolean()
                    ->default(true)
                    ->inline(),
                Hidden::make('user_id')
                    ->default(fn () => Auth::id()),
                
             
                FileUpload::make('image')
                    ->label('Image')
                    ->disk('public')
                    ->directory('Article')
                    ->visibility('public')
                    ->image()
                    ->imagePreviewHeight('150')
                    ->enableDownload()
                    ->enableOpen()
                    ->openable()
                    ->previewable()
                    ->reorderable()
                    ->appendFiles(),
                Select::make('entreprise_id')
                    ->relationship('entreprise', 'nom')
                    ->label('Entreprise')
                    ->searchable()
                    ->preload()
                    ->required(),
                    Textarea::make('description')
                    ->columnSpanFull(),
            ]);
    }
}
