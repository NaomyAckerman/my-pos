<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductUnitPrice extends Model
{
    /** @use HasFactory<\Database\Factories\ProductUnitPriceFactory> */
    use HasFactory;

    protected $fillable = [
        'product_id',
        'unit_id',
        'sell_price',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}
