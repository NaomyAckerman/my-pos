<?php

namespace App\Enums;

enum StockMovementType: string
{
    case IN = 'IN';
    case OUT = 'OUT';
    case ADJUST = 'ADJUST';

    public function label()
    {
        return match ($this) {
            self::IN => 'In',
            self::OUT => 'Out',
            self::ADJUST => 'Adjust',
        };
    }

    public function className()
    {
        return match ($this) {
            self::IN => 'success',
            self::OUT => 'danger',
            self::ADJUST => 'warning',
        };
    }
}
