<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'category_id',
        'location_id',
        'base_unit_id',
        'code',
        'sku',
        'name',
        'image',
        'description',
        'cost_price',
        'sell_price',
        'is_active',
    ];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function baseUnit()
    {
        return $this->belongsTo(Unit::class, 'base_unit_id');
    }

    public function units()
    {
        return $this->hasMany(ProductUnit::class);
    }

    public function unitPrices()
    {
        return $this->hasMany(ProductUnitPrice::class);
    }

    public function stock()
    {
        return $this->hasOne(Stock::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function availableUnits()
    {
        $base = collect([
            (object) [
                'id' => $this->base_unit_id,
                'name' => $this->baseUnit?->name,
                'symbol' => $this->baseUnit?->symbol,
                'sell_price' => $this->sell_price,
                'multiplier' => 1,
                'base' => true
            ]
        ]);

        $additional = $this->units->map(function ($row) {
            return (object) [
                'id' => $row->unit_id,
                'name' => $row->unit?->name,
                'symbol' => $row->unit?->symbol,
                'sell_price' => $row->sell_price,
                'multiplier' => $row->multiplier,
                'base' => false
            ];
        });

        return $base->merge($additional)->values();
    }
}
