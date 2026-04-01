<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum TargetGender: string implements HasLabel, HasColor
{
    case MALE = 'male';
    case FEMALE = 'female';
    case BOTH = 'both';

    public function getLabel(): string | Htmlable | null
    {
        return match ($this) {
            self::MALE => 'Ikhwan',
            self::FEMALE => 'Akhwat',
            self::BOTH => 'Semua',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::MALE => 'blue',
            self::FEMALE => 'pink',
            self::BOTH => 'indigo',
        };
    }
}
