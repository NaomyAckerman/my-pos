<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = [
        'cart_id',
        'product_id',
        'unit_id',
        'qty',
        'discount',
    ];

    // protected $appends = ['product_unit'];

    // protected $hidden = ['productUnits'];

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function productUnits()
    {
        return $this->hasMany(ProductUnit::class, 'product_id', 'product_id');
    }

    // protected function productUnit(): Attribute
    // {
    //     return Attribute::make(
    //         get: function () {
    //             $unit = $this->productUnits
    //                 ->where('unit_id', $this->unit_id)
    //                 ->first();

    //             return (object) [
    //                 'id' => $this->unit_id,
    //                 'name' => $unit->name ?? $this->unit->name,
    //                 'symbol' => $unit->symbol ?? $this->unit->symbol,
    //                 "multiplier" => $unit->multiplier ?? 1,
    //                 "sell_price" => $unit->sell_price ?? $this->product->sell_price,
    //             ];
    //         }
    //     );
    // }
}
