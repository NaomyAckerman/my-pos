<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Sale extends Model
{
    /** @use HasFactory<\Database\Factories\SaleFactory> */
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'cashier_id',
        'invoice_no',
        'subtotal',
        'discount',
        'grand_total',
        'payment_method',
        'paid_amount',
        'change_amount',
    ];

    protected static function booted()
    {
        static::creating(function ($sale) {
            if (!$sale->invoice_no) {
                $ulid = substr(Str::ulid(), -4);
                $date = now()->format('ymd');
                $sale->invoice_no = "TRX-{$date}{$ulid}";
            }
        });
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function cashier()
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }
}
