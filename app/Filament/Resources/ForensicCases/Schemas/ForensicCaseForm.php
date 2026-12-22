<?php

namespace App\Filament\Resources\ForensicCases\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ForensicCaseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('case_id')
                    ->label('Case ID')
                    ->required(),
            ]);
    }
}
