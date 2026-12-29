<?php

namespace App\Filament\Resources\Suspects\RelationManagers;

use App\Filament\Resources\Exhibits\ExhibitResource;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ExhibitsRelationManager extends RelationManager
{
    protected static string $relationship = 'exhibits';

    protected static ?string $relatedResource = ExhibitResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('suspect.company_name')
                    ->sortable(),
                TextColumn::make('item_description')
                    ->searchable(),
                TextColumn::make('model')
                    ->searchable(),
                TextColumn::make('serial_no')
                    ->searchable(),
                TextColumn::make('imei')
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
