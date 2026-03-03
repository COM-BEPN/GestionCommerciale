<?php

namespace App\Filament\Resources\CategorieArticles\Pages;

use App\Filament\Imports\CategorieArticleImporter;
use App\Filament\Resources\CategorieArticles\CategorieArticleResource;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCategorieArticles extends ManageRecords
{
    protected static string $resource = CategorieArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),

            ImportAction::make()
                ->importer(CategorieArticleImporter::class)
                ->label('Importer des Catégories')
        ];
    }
}
