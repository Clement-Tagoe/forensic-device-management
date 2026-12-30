<?php

namespace App\Filament\Resources\WorkSessions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class WorkSessionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('exhibit_id')
                    ->label('Exhibit(item)')
                    ->relationship('Exhibit', 'item_description')
                    ->required(),
                Select::make('activity')
                    ->options([
                        'Extraction' => 'Extraction',
                        'Analysis/Investigation' => 'Analysis/Investigation',
                        'Report' => 'Report',
                    ]),
                TimePicker::make('time_started'),
                TimePicker::make('time_ended'),
                Textarea::make('outcome')
                    ->columnSpanFull(),
                
            ]);
    }
}
