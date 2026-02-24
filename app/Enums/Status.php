<?php

namespace App\Enums;

enum Status: int
{
    case ACTIVE = 1;
    case NON_ACTIVE = 0;

    public function label()
    {
        return match ($this) {
            self::ACTIVE => 'Aktif',
            self::NON_ACTIVE => 'Non-Aktif',
        };
    }

    public function className()
    {
        return match ($this) {
            self::ACTIVE => 'success',
            self::NON_ACTIVE => 'danger',
        };
    }
}
