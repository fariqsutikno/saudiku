<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum DegreeLevel: string implements HasLabel, HasColor
{
    case S1 = 'S1';
    case S2 = 'S2';
    case S3 = 'S3';

    public function getLabel(): string | Htmlable | null
    {
        return match ($this) {
            self::S1 => 'Sarjana (S1)',
            self::S2 => 'Magister (S2)',
            self::S3 => 'Doktor (S3)',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::S1 => 'blue',
            self::S2 => 'purple',
            self::S3 => 'indigo',
        };
    }
}
