<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $query = StockTransaction::with(['product', 'user'])->latest('transaction_date');

        if ($search = $request->search) {
            $query->where('reference_number', 'like', "%{$search}%");
        }
        if ($type = $request->type) {
            $query->where('type', $type);
        }
        if ($from = $request->from) {
            $query->whereDate('transaction_date', '>=', $from);
        }
        if ($to = $request->to) {
            $query->whereDate('transaction_date', '<=', $to);
        }

        $transactions = $query->paginate(25);
        return view('stock.index', compact('transactions'));
    }

    public function show(StockTransaction $transaction)
    {
        $transaction->load(['product', 'user', 'purchaseOrder']);
        return view('stock.show', compact('transaction'));
    }

    public function adjust(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type'       => 'required|in:in,out,adjustment,damage,return,transfer',
            'quantity'   => 'required|integer|min:1',
            'reason'     => 'required|string|max:500',
        ]);

        $product = Product::findOrFail($data['product_id']);
        $delta   = in_array($data['type'], ['out', 'damage', 'transfer']) ? -$data['quantity'] : $data['quantity'];
        $before  = $product->quantity;
        $after   = max(0, $before + $delta);

        StockTransaction::create([
            'product_id'       => $product->id,
            'user_id'          => auth()->id(),
            'type'             => $data['type'],
            'quantity'         => $delta,
            'quantity_before'  => $before,
            'quantity_after'   => $after,
            'reason'           => $data['reason'],
            'transaction_date' => now(),
        ]);

        $product->update(['quantity' => $after]);

        // Check and create alerts
        app(\App\Services\AlertService::class)->checkProduct($product->fresh());

        return back()->with('success', 'Stock adjusted successfully.');
    }
}
