<?php

namespace App\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum PostStatus: string implements HasLabel, HasColor, HasIcon
{
    case DRAFT = 'draft';
    case SCHEDULED = 'scheduled';
    case PUBLISHED = 'published';
    case ARCHIVED = 'archived';

    public function getLabel(): string | Htmlable | null
    {
        return match ($this) {
            self::DRAFT => 'Draft',
            self::SCHEDULED => 'Terjadwal',
            self::PUBLISHED => 'Terbit',
            self::ARCHIVED => 'Diarsipkan',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::DRAFT => 'gray',
            self::SCHEDULED => 'amber',
            self::PUBLISHED => 'emerald',
            self::ARCHIVED => 'rose',
        };
    }

    public function getIcon(): string | BackedEnum | Htmlable | null
    {
        return match ($this) {
            self::DRAFT => 'pencil-square',
            self::SCHEDULED => 'clock',
            self::PUBLISHED => 'check-circle',
            self::ARCHIVED => 'archive-box',
        };
    }
}
