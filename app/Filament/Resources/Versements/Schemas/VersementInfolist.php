<?php

namespace App\Filament\Resources\Versements\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class VersementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('reference')
                    ->placeholder('-'),
                TextEntry::make('vente.reference')
                    ->label('Référence Vente'),
                TextEntry::make('agence.nom')
                    ->label('Agence'),
                TextEntry::make('caisse.nom')
                    ->label('Caisse'),
                TextEntry::make('montant')
                    ->numeric(),
                TextEntry::make('mode_paiement')
                    ->placeholder('-'),
                TextEntry::make('detail')
                    ->placeholder('-'),
                TextEntry::make('cloture')
                    ->placeholder('-'),
                TextEntry::make('user.name')
                    ->label('Opérateur'),
                TextEntry::make('entreprise.nom')
                    ->label('Entreprise'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
