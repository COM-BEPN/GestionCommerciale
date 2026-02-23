<?php

namespace App\Filament\Resources\GestionOpportunites\Schemas;

use App\Models\Client;
use App\Models\Employe;
use Filament\Schemas\Schema;
use App\Models\ContactClient;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Slider;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Wizard;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Forms\Components\DateTimePicker;

class GestionOpportuniteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                  Wizard::make([
                      Step::make('INFORMATION OPPORTUNITE')
                        ->schema([
                     Grid::make()
                ->schema([
                TextInput::make('designation')
                    ->label('Opportunité')
                    ->required(),
                Select::make('client_id')
                    ->label('Client')
                    ->relationship('client', 'nom')
                    ->searchable()
                    ->required()
                    ->preload()
                    ->createOptionForm([
                Select::make('type_client_id')
                    ->relationship('typeClient', 'designation')
                    ->label('Type Client')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('condition_commerciale_id')
                    ->relationship('conditionCommerciale', 'designation')
                    ->label('Condition Commerciale')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('nom')
                    ->label("Raison Sociale/Nom Client")
                    ->required(),
                TextInput::make('numero_fiscale')
                    ->label('Numero Fiscale'),
                TextInput::make('email')
                    ->label('Email')
                    ->email(),
                TextInput::make('telephone')
                    ->label('Téléphone')
                    ->required(),
                TextInput::make('ville'),
                TextInput::make('adresse'),
                // TextInput::make('code_client'),
                Hidden::make('user_id')
                    ->default(fn () => Auth::id()),
                Hidden::make('entreprise_id')
                    ->default(fn () => Auth::user()->entreprise_id),
                        ])
                    ->createOptionUsing(function (array $data): int {
                        return Client::create($data)->getKey();
                    })
                    ->editOptionForm([
                Select::make('type_client_id')
                    ->relationship('typeClient', 'designation')
                    ->label('Type Client')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('condition_commerciale_id')
                    ->relationship('conditionCommerciale', 'designation')
                    ->label('Condition Commerciale')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('nom')
                    ->label("Raison Sociale/Nom Client")
                    ->required(),
                TextInput::make('numero_fiscale')
                    ->label('Numero Fiscale'),
                TextInput::make('email')
                    ->label('Email')
                    ->email(),
                TextInput::make('telephone')
                    ->label('Téléphone')
                    ->required(),
                TextInput::make('ville'),
                TextInput::make('adresse'),
                // TextInput::make('code_client'),
                Hidden::make('user_id')
                    ->default(fn () => Auth::id()),
                Hidden::make('entreprise_id')
                    ->default(fn () => Auth::user()->entreprise_id),
                        ])
                        ->updateOptionUsing(function (array $data, Schema $schema) {
                            $schema->getRecord()?->update($data);
                        }),
                Select::make('contact_client_id')
                    ->label('Contact Client')
                    ->relationship(
                        'contactClient',
                        'nom',
                        fn ($query, callable $get) =>
                            $query->where('client_id', $get('client_id'))
                    )
                    ->searchable()
                    ->preload()
                    ->required()
                    ->reactive()
                    ->getOptionLabelFromRecordUsing(
                        fn (ContactClient $record) =>
                            "{$record->nom} - {$record->poste} ({$record->telephone})"
                    ),


                    
                TextInput::make('revenu')
                    ->label('Revenue Attendu'),
              
                Select::make('probabilite')
                    ->label('Probabilité')
                    ->options([
                        "10%"=>"10%",
                        "30%"=>"30%",
                        "50%"=>"50%",
                        "75%"=>"75%",
                        "90%"=>"90%",
                    ])
                    ->default('10%'),

                Slider::make('priorite')
                    ->range(minValue: 1, maxValue: 3)
                    ->label('Priorité')
                    ->tooltips(true)
                    ->fillTrack()
                    ->decimalPlaces(0),

                Select::make('statut')
                    ->options([
                        "NOUVEAU"=>"NOUVEAU",
                        "QUALIFIE"=>"QUALIFIE",
                        "PROPOSITION"=>"PROPOSITION",
                        "GAGNE"=>"GAGNE",
                        "PERDU"=>"PERDU",
                    ])
                    ->default('NOUVEAU'),
                // Toggle::make('etat')
                //     ->required(),
                TextInput::make('lieu')
                    ->label('Lieu Visite'),
                DateTimePicker::make('date_visite')
                    ->required()
                    ->default(fn () => \Illuminate\Support\Carbon::now())
                    ->label('Date Visite'),
                DateTimePicker::make('date_fermeture')
                    ->label('Date Cloture Prevue'),
                RichEditor::make('detail')
                    ->columnSpanFull()
                    ->label('Détail Visite'),
                Select::make('employe_id')
                    ->relationship('employe', 'nom')
                    ->label('Responsable')
                    ->default(fn () => Auth::user()->employe_id ),
                Hidden::make('user_id')
                    ->default(fn () => Auth::id()),
                Hidden::make('entreprise_id')
                    ->default(fn () => Auth::user()->entreprise_id),
                    
                     ])->columns(2)
                     ]),

                  Step::make('ACTION REALISE')
                        ->schema([

                            Repeater::make('suivieOpportunite')
                            ->relationship('suivieOpportunite')
                            ->schema([
                                Section::make()
                                        ->schema([
                            Select::make('contact_client_id')
                                ->label('Contact Client')
                                ->relationship(
                                    'contactClient',
                                    'nom',
                                    fn ($query, callable $get) =>
                                        $query->where('client_id', $get('../../client_id'))
                                )
                                ->searchable()
                                ->preload()
                                ->required()
                                ->reactive()
                                ->getOptionLabelFromRecordUsing(
                                    fn (ContactClient $record) =>
                                        "{$record->nom} - {$record->poste} ({$record->telephone})"
                                ),
                            Select::make('action')
                                ->options([
                                    "RENCONTRE PHYSIQUE"=>"RENCONTRE PHYSIQUE",
                                    "APPEL TELEPHONIQUE"=>"APPEL TELEPHONIQUE",
                                    "ENVOI D'EMAIL"=>"ENVOI D'EMAIL",
                                    "AUTRE"=>"AUTRE",
                                ])
                                ->default('RENCONTRE PHYSIQUE'),
                            DateTimePicker::make('date_action')
                                ->required()
                                ->default(fn () => \Illuminate\Support\Carbon::now())
                                ->label('Date Visite'),
                                Select::make('employe_id')
                                    ->relationship('employe', 'nom')
                                    ->label('Responsable')
                                    ->default(fn () => Auth::user()->employe_id )
                                    ->getOptionLabelFromRecordUsing(
                                        fn (Employe $record) =>
                                            "{$record->nom} - {$record->prenom} ({$record->poste})"
                                    ),
                            Textarea::make('detail')
                                ->columnSpanFull()
                                ->label('Détail Visite'),
                            Hidden::make('user_id')
                                ->default(fn () => Auth::id()),
                                ])->columns(2)
                                ])->columnSpanFull()
                                ]),
                ])->columnSpanFull(),
                ]);
    }
}
