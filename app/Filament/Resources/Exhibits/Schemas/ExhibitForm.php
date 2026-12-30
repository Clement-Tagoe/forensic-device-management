<?php

namespace App\Filament\Resources\Exhibits\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ExhibitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Select::make('suspect_id')
                            ->relationship('Suspect', 'company_name')
                            ->required(),
                        TextInput::make('item_description')
                            ->required(),
                        TextInput::make('model'),
                        TextInput::make('serial_no'),
                        TextInput::make('imei')
                            ->label('IMEI'),
                        Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'ongoing' => 'Activity Ongoing',
                                'completed' => 'Completed',
                                
                            ]),
                        Select::make('location')
                            ->options([
                                'storage' => 'Storage',
                                'workstation' => 'Work Station',
                            ]),
                        Select::make('user_id')
                            ->relationship('Assignee', 'name')
                            ->label('Assigned To')
                            ->searchable()
                            ->preload()
                ])
            ]);
    }
}
