<?php

namespace App\Filament\Resources\Suspects\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SuspectInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        TextEntry::make('forensicCase.case_id')
                            ->label('Forensic Case ID'),
                        TextEntry::make('suspect_name')
                            ->placeholder('-'),
                        TextEntry::make('company_name'),
                        TextEntry::make('offense'),
                        TextEntry::make('date')
                            ->label('Date of Seizure')
                            ->date(),
                        TextEntry::make('location_of_seizure'),
                ])->columns(3)->columnSpanFull(),
                Section::make()
                    ->schema([
                        Group::make([
                                TextEntry::make('creator.name')
                                    ->label('Created by'), 
                                TextEntry::make('editor.name')
                                    ->label('Edited by'),
                                TextEntry::make('destroyer.name') 
                                    ->label('Deleted by')
                                ])->columns(3),
                        Group::make([
                                TextEntry::make('created_at')
                                    ->dateTime(),
                                TextEntry::make('updated_at')
                                    ->dateTime(),
                                TextEntry::make('deleted_at')
                                    ->dateTime(),
                                ])->columns(3),
                    ])->columnSpanFull()
                
            ]);
    }
}
