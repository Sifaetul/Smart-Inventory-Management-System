<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'sku', 'barcode', 'description', 'category_id',
        'unit_price', 'cost_price', 'unit', 'quantity',
        'min_stock_level', 'reorder_point', 'max_stock_level',
        'location', 'is_active',
    ];

    protected $casts = [
        'unit_price'      => 'decimal:2',
        'cost_price'      => 'decimal:2',
        'quantity'        => 'integer',
        'min_stock_level' => 'integer',
        'reorder_point'   => 'integer',
        'max_stock_level' => 'integer',
        'is_active'       => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function stockTransactions()
    {
        return $this->hasMany(StockTransaction::class);
    }

    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->quantity <= 0) return 'out_of_stock';
        if ($this->quantity <= 5) return 'low_stock';
        if ($this->quantity > $this->max_stock_level) return 'overstock';
        return 'normal';
    }

    public function scopeSearch($query, $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
              ->orWhere('sku', 'like', "%{$term}%")
              ->orWhere('barcode', 'like', "%{$term}%");
        });
    }

    public function scopeStockStatus($query, $status)
    {
        return match ($status) {
            'out'  => $query->where('quantity', '<=', 0),
            'low'  => $query->where('quantity', '<=', 5)->where('quantity', '>', 0),
            'over' => $query->whereColumn('quantity', '>', 'max_stock_level'),
            default => $query,
        };
    }
}