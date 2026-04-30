<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function valuation(Request $request)
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->where('quantity', '>', 0)
            ->orderByDesc(DB::raw('quantity * cost_price'))
            ->get();

        $totalCostValue   = $products->sum(fn($p) => $p->quantity * $p->cost_price);
        $totalRetailValue = $products->sum(fn($p) => $p->quantity * $p->unit_price);

        $byCategory = Category::withCount('products')
            ->get()
            ->map(function ($cat) {
                $cat->cost_value   = $cat->products()->sum(DB::raw('quantity * cost_price'));
                $cat->retail_value = $cat->products()->sum(DB::raw('quantity * unit_price'));
                return $cat;
            })
            ->filter(fn($c) => $c->cost_value > 0)
            ->sortByDesc('cost_value')
            ->values();

        return view('reports.valuation', compact('products', 'totalCostValue', 'totalRetailValue', 'byCategory'));
    }

    public function movement(Request $request)
    {
        $from = $request->from ?? now()->subMonth()->toDateString();
        $to   = $request->to ?? now()->toDateString();

        $movements = StockTransaction::with(['product', 'user'])
            ->whereBetween('transaction_date', [$from.' 00:00:00', $to.' 23:59:59'])
            ->when($request->type, fn($q, $t) => $q->where('type', $t))
            ->latest('transaction_date')
            ->paginate(30);

        $summary = StockTransaction::select('type', DB::raw('COUNT(*) as count'), DB::raw('SUM(ABS(quantity)) as total_qty'))
            ->whereBetween('transaction_date', [$from.' 00:00:00', $to.' 23:59:59'])
            ->groupBy('type')
            ->get()
            ->keyBy('type');

        return view('reports.movement', compact('movements', 'summary', 'from', 'to'));
    }

    public function suppliers(Request $request)
    {
        $suppliers = Supplier::withCount('purchaseOrders')
            ->withSum(['purchaseOrders as total_spend' => fn($q) => $q->where('status', 'received')], 'total_amount')
            ->orderByDesc('total_spend')
            ->get();

        return view('reports.suppliers', compact('suppliers'));
    }
}
