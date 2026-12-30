<?php

namespace App\Filament\Resources\Exhibits\Tables;

use Dom\Text;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\TextSize;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ExhibitsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('suspect.company_name')
                    ->sortable(),
                TextColumn::make('item_description')
                    ->searchable(),
                TextColumn::make('model')
                    ->searchable(),
                TextColumn::make('imei')
                    ->label('IMEI')
                    ->searchable(),
                TextColumn::make('status')
                    ->size(TextSize::Large)
                    ->badge(),
                TextColumn::make('location')
                    ->size(TextSize::Large)
                    ->badge(),
                TextColumn::make('assignee.name'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
