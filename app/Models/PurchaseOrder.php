<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PurchaseOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'po_number', 'supplier_id', 'user_id', 'status',
        'order_date', 'expected_date', 'received_date',
        'subtotal', 'tax_amount', 'total_amount',
        'notes', 'approved_by', 'approved_at',
    ];

    protected $casts = [
        'order_date'    => 'datetime',
        'expected_date' => 'datetime',
        'received_date' => 'datetime',
        'approved_at'   => 'datetime',
        'subtotal'      => 'decimal:2',
        'tax_amount'    => 'decimal:2',
        'total_amount'  => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($po) {
            if (empty($po->po_number)) {
                $po->po_number = 'PO-' . date('Ymd') . '-' . str_pad(static::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'purchase_order_id');
    }

    public function stockTransactions()
    {
        return $this->hasMany(StockTransaction::class, 'purchase_order_id');
    }

    public function recalculateTotals()
    {
        $subtotal = $this->items->sum(fn($i) => $i->unit_price * $i->quantity_ordered);
        $this->update([
            'subtotal' => $subtotal,
            'total_amount' => $subtotal + $this->tax_amount,
        ]);
    }
}
