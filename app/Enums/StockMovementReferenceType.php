<?php

namespace App\Enums;

enum StockMovementReferenceType: string
{
    case PURCHASE = 'PURCHASE';
    case SALE = 'SALE';
    case RETURN = 'RETURN';
    case ADJUSTMENT = 'ADJUSTMENT';

    public function label()
    {
        return match ($this) {
            self::PURCHASE => 'Pembelian',
            self::SALE => 'Penjualan',
            self::RETURN => 'Pengembalian',
            self::ADJUSTMENT => 'Adjustment',
        };
    }
}
