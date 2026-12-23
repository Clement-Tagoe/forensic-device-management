<?php

namespace App\Filament\Resources\Exhibits;

use App\Filament\Resources\Exhibits\Pages\CreateExhibit;
use App\Filament\Resources\Exhibits\Pages\EditExhibit;
use App\Filament\Resources\Exhibits\Pages\ListExhibits;
use App\Filament\Resources\Exhibits\Pages\ViewExhibit;
use App\Filament\Resources\Exhibits\Schemas\ExhibitForm;
use App\Filament\Resources\Exhibits\Schemas\ExhibitInfolist;
use App\Filament\Resources\Exhibits\Tables\ExhibitsTable;
use App\Models\Exhibit;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ExhibitResource extends Resource
{
    protected static ?string $model = Exhibit::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::NumberedList;

    protected static string | UnitEnum | null $navigationGroup = 'Lab';

    protected static ?string $recordTitleAttribute = 'item_description';
    
    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return ExhibitForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ExhibitInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ExhibitsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListExhibits::route('/'),
            'create' => CreateExhibit::route('/create'),
            'view' => ViewExhibit::route('/{record}'),
            'edit' => EditExhibit::route('/{record}/edit'),
        ];
    }
}
