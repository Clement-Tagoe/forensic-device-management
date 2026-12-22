<?php

namespace App\Filament\Resources\ForensicCases\Pages;

use App\Filament\Resources\ForensicCases\ForensicCaseResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewForensicCase extends ViewRecord
{
    protected static string $resource = ForensicCaseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
