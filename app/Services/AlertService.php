<?php

namespace App\Services;

use App\Models\Alert;
use App\Models\Product;

class AlertService
{
    public function checkProduct(Product $product): void
    {
        // Clear existing unresolved alerts for this product
        Alert::where('product_id', $product->id)
            ->whereIn('type', ['low_stock', 'out_of_stock', 'overstock'])
            ->where('is_resolved', false)
            ->update(['is_resolved' => true, 'resolved_at' => now()]);

        if ($product->quantity <= 0) {
            Alert::create([
                'product_id' => $product->id,
                'type'       => 'out_of_stock',
                'severity'   => 'critical',
                'message'    => "⚠ {$product->name} is OUT OF STOCK (SKU: {$product->sku})",
            ]);
        } elseif ($product->quantity <= $product->min_stock_level) {
            Alert::create([
                'product_id' => $product->id,
                'type'       => 'low_stock',
                'severity'   => 'warning',
                'message'    => "Low stock: {$product->name} — {$product->quantity} {$product->unit} remaining (min: {$product->min_stock_level})",
            ]);
        } elseif ($product->max_stock_level > 0 && $product->quantity > $product->max_stock_level) {
            Alert::create([
                'product_id' => $product->id,
                'type'       => 'overstock',
                'severity'   => 'info',
                'message'    => "Overstock: {$product->name} has {$product->quantity} {$product->unit} (max: {$product->max_stock_level})",
            ]);
        }
    }

    public function checkAll(): void
    {
        Product::where('is_active', true)->each(fn($p) => $this->checkProduct($p));
    }
}
