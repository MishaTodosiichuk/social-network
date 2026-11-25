<?php

namespace App\Enums;

enum YesNoEnum: string
{
    case YES = 'yes';
    case NO = 'no';

    public function label(): string
    {
        return match ($this) {
            self::YES => 'Так',
            self::NO => 'Ні',
        };
    }

    public function isYes(): bool
    {
        return $this === self::YES;
    }
}
