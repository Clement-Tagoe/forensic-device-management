<?php

namespace App\Filament\Resources\Exhibits\Schemas;

use Dom\Text;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ExhibitInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        TextEntry::make('suspect.company_name'),
                        TextEntry::make('item_description'),
                        TextEntry::make('model'),
                        TextEntry::make('serial_no'),
                        TextEntry::make('imei')
                            ->label('IMEI'),
                        TextEntry::make('status')
                            ->badge(),
                        TextEntry::make('location')
                            ->badge(),
                        TextEntry::make('assignee.name')
                            ->label('Assigned To'),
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
