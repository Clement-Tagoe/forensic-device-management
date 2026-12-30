<?php

namespace App\Filament\Resources\WorkSessions;

use App\Filament\Resources\WorkSessions\Pages\CreateWorkSession;
use App\Filament\Resources\WorkSessions\Pages\EditWorkSession;
use App\Filament\Resources\WorkSessions\Pages\ListWorkSessions;
use App\Filament\Resources\WorkSessions\Pages\ViewWorkSession;
use App\Filament\Resources\WorkSessions\Schemas\WorkSessionForm;
use App\Filament\Resources\WorkSessions\Schemas\WorkSessionInfolist;
use App\Filament\Resources\WorkSessions\Tables\WorkSessionsTable;
use App\Models\WorkSession;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class WorkSessionResource extends Resource
{
    protected static ?string $model = WorkSession::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::AdjustmentsVertical;

    protected static ?string $recordTitleAttribute = 'activity';

    protected static string | UnitEnum | null $navigationGroup = 'Lab';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return WorkSessionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return WorkSessionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WorkSessionsTable::configure($table);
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
            'index' => ListWorkSessions::route('/'),
            'create' => CreateWorkSession::route('/create'),
            'view' => ViewWorkSession::route('/{record}'),
            'edit' => EditWorkSession::route('/{record}/edit'),
        ];
    }
}
