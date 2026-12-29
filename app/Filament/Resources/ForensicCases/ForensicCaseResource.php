<?php

namespace App\Filament\Resources\ForensicCases;

use App\Filament\Resources\ForensicCases\Pages\CreateForensicCase;
use App\Filament\Resources\ForensicCases\Pages\EditForensicCase;
use App\Filament\Resources\ForensicCases\Pages\ListForensicCases;
use App\Filament\Resources\ForensicCases\Pages\ViewForensicCase;
use App\Filament\Resources\ForensicCases\RelationManagers\SuspectsRelationManager;
use App\Filament\Resources\ForensicCases\Schemas\ForensicCaseForm;
use App\Filament\Resources\ForensicCases\Schemas\ForensicCaseInfolist;
use App\Filament\Resources\ForensicCases\Tables\ForensicCasesTable;
use App\Models\ForensicCase;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ForensicCaseResource extends Resource
{
    protected static ?string $model = ForensicCase::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | UnitEnum | null $navigationGroup = 'Lab';

    protected static ?string $recordTitleAttribute = 'case_id';
    
    protected static ?int $navigationSort = 1;


    public static function form(Schema $schema): Schema
    {
        return ForensicCaseForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ForensicCaseInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ForensicCasesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            SuspectsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListForensicCases::route('/'),
            'create' => CreateForensicCase::route('/create'),
            'view' => ViewForensicCase::route('/{record}'),
            'edit' => EditForensicCase::route('/{record}/edit'),
        ];
    }
}
