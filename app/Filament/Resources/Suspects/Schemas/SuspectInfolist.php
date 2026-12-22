<?php

namespace App\Filament\Resources\Suspects\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class SuspectInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('forensic_case_id')
                    ->numeric(),
                TextEntry::make('suspect_name')
                    ->placeholder('-'),
                TextEntry::make('company_name'),
                TextEntry::make('offense'),
                TextEntry::make('date')
                    ->date(),
                TextEntry::make('location_of_seizure'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
