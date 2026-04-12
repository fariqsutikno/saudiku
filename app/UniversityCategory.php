<?php

namespace App;

use Illuminate\Contracts\Support\Htmlable;

enum UniversityCategory: string
{
    case UMUM = 'umum';
    case AGAMA = 'agama';
    case CAMPURAN = 'campuran';

    public function getLabel(): string | Htmlable | null
    {
        return $this->name;
    }

    public function getDescription(): string | Htmlable | null
    {
        return match ($this) {
            self::UMUM => 'Fokus pada rumpun ilmu sains, teknologi, sosial, dan humaniora tanpa program studi keagamaan khusus.',
            self::AGAMA => 'Fokus eksklusif pada program studi keagamaan seperti Syariah, Tarbiyah, Ushuluddin, dan sejenisnya.',
            self::CAMPURAN => 'Fokus pada kombinasi program studi umum dan keagamaan.',
        };
    }
}
