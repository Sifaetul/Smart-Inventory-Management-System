<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 'user_id', 'type', 'quantity',
        'quantity_before', 'quantity_after', 'unit_cost',
        'reference_number', 'reason', 'notes', 'transaction_date',
        'purchase_order_id',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'quantity_before' => 'integer',
        'quantity_after' => 'integer',
        'unit_cost' => 'decimal:2',
        'transaction_date' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($tx) {
            if (empty($tx->reference_number)) {
                $tx->reference_number = 'TXN-' . strtoupper(\Illuminate\Support\Str::random(8));
            }
            if (empty($tx->transaction_date)) {
                $tx->transaction_date = now();
            }
        });
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }
}
