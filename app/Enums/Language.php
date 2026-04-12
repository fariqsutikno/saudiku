<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum Language: string implements HasLabel, HasColor
{
    case ARABIC = 'arabic';
    case ENGLISH = 'english';
    case BOTH = 'both';

    public function getLabel(): string | Htmlable | null
    {
        return match ($this) {
            self::ARABIC => 'Bahasa Arab',
            self::ENGLISH => 'Bahasa Inggris',
            self::BOTH => 'Keduanya (Arab & Inggris)',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::ARABIC => 'green',
            self::ENGLISH => 'blue',
            self::BOTH => 'purple',
        };
    }
}
