<?php

namespace App\Filament\Resources\WorkSessions\Schemas;

use App\Models\WorkSession;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class WorkSessionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user_id')
                    ->numeric(),
                TextEntry::make('exhibit_id')
                    ->numeric(),
                TextEntry::make('activity'),
                TextEntry::make('time_started')
                    ->time()
                    ->placeholder('-'),
                TextEntry::make('time_ended')
                    ->time()
                    ->placeholder('-'),
                TextEntry::make('outcome')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('status'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (WorkSession $record): bool => $record->trashed()),
                TextEntry::make('created_by')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('updated_by')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('deleted_by')
                    ->numeric()
                    ->placeholder('-'),
            ]);
    }
}
