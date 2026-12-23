<?php

namespace App\Filament\Resources\Exhibits\Pages;

use App\Filament\Resources\Exhibits\ExhibitResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewExhibit extends ViewRecord
{
    protected static string $resource = ExhibitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
