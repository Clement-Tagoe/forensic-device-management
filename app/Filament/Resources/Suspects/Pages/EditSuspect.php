<?php

namespace App\Filament\Resources\Suspects\Pages;

use App\Filament\Resources\Suspects\SuspectResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditSuspect extends EditRecord
{
    protected static string $resource = SuspectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
