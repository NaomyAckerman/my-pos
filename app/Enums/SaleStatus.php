<?php

namespace App\Enums;

enum SaleStatus: string
{
    case PAID = 'PAID';
    case PENDING = 'PENDING';
    case CANCEL = 'CANCEL';

    public function label()
    {
        return match ($this) {
            self::PAID => 'Dibayar',
            self::PENDING => 'Menunggu',
            self::CANCEL => 'Batal',
        };
    }

    public function className()
    {
        return match ($this) {
            self::PAID => 'success',
            self::PENDING => 'warning',
            self::CANCEL => 'danger',
        };
    }
}
