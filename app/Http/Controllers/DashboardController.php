<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\Category;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\StockTransaction;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_products'    => Product::where('is_active', true)->count(),
            'total_stock_value' => Product::where('is_active', true)->sum(DB::raw('quantity * cost_price')),
            'low_stock_count'   => Product::where('is_active', true)->whereColumn('quantity', '<=', 'min_stock_level')->where('quantity', '>', 0)->count(),
            'out_of_stock'      => Product::where('is_active', true)->where('quantity', '<=', 0)->count(),
            'pending_orders'    => PurchaseOrder::whereIn('status', ['draft', 'pending', 'approved'])->count(),
            'active_suppliers'  => Supplier::where('status', 'active')->count(),
            'unresolved_alerts' => Alert::unresolved()->count(),
        ];

        $stockMovement = StockTransaction::select(
            DB::raw('DATE(transaction_date) as date'),
            DB::raw('SUM(CASE WHEN quantity > 0 THEN quantity ELSE 0 END) as stock_in'),
            DB::raw('SUM(CASE WHEN quantity < 0 THEN ABS(quantity) ELSE 0 END) as stock_out')
        )
        ->where('transaction_date', '>=', now()->subDays(30))
        ->groupBy(DB::raw('DATE(transaction_date)'))
        ->orderBy('date')
        ->get();

        $categoryDistribution = Category::withCount('products')->get()
            ->map(function ($c) {
                $c->value = $c->products()->sum(DB::raw('quantity * cost_price'));
                return $c;
            })
            ->filter(fn($c) => $c->value > 0)
            ->sortByDesc('value')
            ->take(5)
            ->map(fn($c) => (object)['name' => $c->name, 'value' => (float)$c->value])
            ->values();

        $topProducts = Product::where('is_active', true)
            ->withSum(['stockTransactions as out_qty' => function ($q) {
                $q->where('type', 'out')->where('transaction_date', '>=', now()->subDays(30));
            }], 'quantity')
            ->orderBy('out_qty')
            ->limit(10)
            ->get()
            ->map(function($p) {
                $p->out_qty = abs($p->out_qty ?? 0);
                return $p;
            })
            ->filter(fn($p) => $p->out_qty > 0)
            ->sortByDesc('out_qty')
            ->take(5)
            ->values();

        $recentAlerts = Alert::unresolved()->with('product')->latest()->limit(5)->get();

        return view('dashboard.index', compact(
            'stats', 'stockMovement', 'categoryDistribution', 'topProducts', 'recentAlerts'
        ));
    }
}