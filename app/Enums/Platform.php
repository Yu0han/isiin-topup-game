<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum Platform: string implements HasLabel
{
    case Mobile = 'mobile';
    case Pc = 'pc';
    case Both = 'both';

    public function getLabel(): string
    {
        return $this->label();
    }

    public function label(): string
    {
        return match ($this) {
            self::Mobile => 'Mobile',
            self::Pc => 'PC',
            self::Both => 'Mobile & PC',
        };
    }
}
