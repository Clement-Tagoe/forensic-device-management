<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum ExhibitLocation: string implements HasLabel, HasIcon, HasColor
{
    case Storage = 'storage';
    case Workstation = 'workstation';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Storage => 'Storage',
            self::Workstation => 'Workstation',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::Storage => 'heroicon-o-archive-box',
            self::Workstation => 'heroicon-o-computer-desktop',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::Storage => 'gray',
            self::Workstation => 'success',
        };
    }
}
