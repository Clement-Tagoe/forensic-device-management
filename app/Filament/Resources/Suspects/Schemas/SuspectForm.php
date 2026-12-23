<?php

namespace App\Filament\Resources\Suspects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SuspectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    Select::make('forensic_case_id')
                        ->relationship('forensicCase', 'case_id')
                        ->required()
                        ->createOptionForm([
                            TextInput::make('case_id')
                            ->label('Case ID')
                            ->required()
                            ->unique(),
                        ]),
                    TextInput::make('suspect_name'),
                    TextInput::make('company_name')
                        ->required(),
                    TextInput::make('offense')
                        ->required(),
                    Group::make()
                        ->columns(2)
                        ->schema([
                            DatePicker::make('date')
                                ->label('Date of Seizure')
                                ->required(),
                            TimePicker::make('time')
                                ->label('Time of Seizure')
                                ->required(),
                                ]),
                    TextInput::make('location_of_seizure')
                        ->required(),
                ])
            ]);
    }
}
