<?php

namespace App\Filament\Resources\ForensicCases\RelationManagers;

use App\Filament\Resources\Suspects\SuspectResource;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SuspectsRelationManager extends RelationManager
{
    protected static string $relationship = 'suspects';

    protected static ?string $relatedResource = SuspectResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('forensicCase.case_id')
                    ->label('Case ID')
                    ->sortable(),
                TextColumn::make('suspect_name')
                    ->searchable(),
                TextColumn::make('company_name')
                    ->searchable(),
                TextColumn::make('offense')
                    ->searchable(),
                TextColumn::make('date')
                    ->label('Date/Time of Seizure')
                    ->date()
                    ->sortable(),
                TextColumn::make('location_of_seizure')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->headerActions([
                CreateAction::make(),
            ]);
    }
}
