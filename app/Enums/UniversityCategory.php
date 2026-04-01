<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum UniversityCategory: string implements HasLabel, HasColor
{
    case UMUM = 'umum';
    case AGAMA = 'agama';
    case CAMPURAN = 'campuran';

    public function getLabel(): string | Htmlable | null
    {
        return match ($this) {
            self::UMUM => 'Ranah Umum Saja',
            self::AGAMA => 'Ranah Agama Saja',
            self::CAMPURAN => 'Keduanya (Umum & Agama)',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::UMUM => 'cyan',
            self::AGAMA => 'emerald',
            self::CAMPURAN => 'orange',
        };
    }
}