<?php

namespace App\Filament\Resources\Exhibits\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ExhibitInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('suspect.company_name'),
                TextEntry::make('item_description'),
                TextEntry::make('model'),
                TextEntry::make('serial_no'),
                TextEntry::make('imei'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
