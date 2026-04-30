<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\StockTransaction;
use App\Models\Supplier;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = PurchaseOrder::with('supplier')->latest('order_date');
        if ($s = $request->search) {
            $query->where('po_number', 'like', "%{$s}%");
        }
        if ($status = $request->status) {
            $query->where('status', $status);
        }
        $orders = $query->paginate(20);
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $suppliers = Supplier::where('status', 'active')->orderBy('name')->get();
        $products  = Product::where('is_active', true)->with('category')->orderBy('name')->get();
        return view('orders.create', compact('suppliers', 'products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'supplier_id'   => 'required|exists:suppliers,id',
            'expected_date' => 'nullable|date',
            'notes'         => 'nullable|string',
            'tax_amount'    => 'nullable|numeric|min:0',
            'items'         => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $order = PurchaseOrder::create([
            'supplier_id'   => $data['supplier_id'],
            'user_id'       => auth()->id(),
            'status'        => 'pending',
            'order_date'    => now(),
            'expected_date' => $data['expected_date'] ?? null,
            'notes'         => $data['notes'] ?? null,
            'tax_amount'    => $data['tax_amount'] ?? 0,
            'subtotal'      => 0,
            'total_amount'  => 0,
        ]);

        foreach ($data['items'] as $item) {
            $total = $item['quantity'] * $item['unit_price'];
            OrderItem::create([
                'purchase_order_id' => $order->id,
                'product_id'        => $item['product_id'],
                'quantity_ordered'  => $item['quantity'],
                'quantity_received' => 0,
                'unit_price'        => $item['unit_price'],
                'total_price'       => $total,
            ]);
        }

        $order->load('items');
        $order->recalculateTotals();

        return redirect()->route('orders.show', $order)->with('success', 'Purchase order created.');
    }

    public function show(PurchaseOrder $order)
    {
        $order->load(['supplier', 'user', 'approvedBy', 'items.product']);
        return view('orders.show', compact('order'));
    }

    public function edit(PurchaseOrder $order)
    {
        if (!in_array($order->status, ['draft', 'pending'])) {
            return back()->with('error', 'Only draft/pending orders can be edited.');
        }
        $suppliers = Supplier::where('status', 'active')->get();
        $products  = Product::where('is_active', true)->get();
        return view('orders.edit', compact('order', 'suppliers', 'products'));
    }

    public function update(Request $request, PurchaseOrder $order)
    {
        // simplified update
        $order->update($request->only(['notes', 'expected_date', 'tax_amount']));
        $order->recalculateTotals();
        return redirect()->route('orders.show', $order)->with('success', 'Order updated.');
    }

    public function destroy(PurchaseOrder $order)
    {
        if ($order->status === 'received') {
            return back()->with('error', 'Cannot delete a received order.');
        }
        $order->items()->delete();
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Order deleted.');
    }

    public function approve(PurchaseOrder $order)
    {
        if (!in_array($order->status, ['draft', 'pending'])) {
            return back()->with('error', 'Order cannot be approved.');
        }
        $order->update([
            'status'      => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
        return back()->with('success', 'Order approved.');
    }

    public function showReceive(PurchaseOrder $order)
    {
        $order->load(['supplier', 'items.product']);
        return view('orders.receive', compact('order'));
    }

    public function processReceive(Request $request, PurchaseOrder $order)
    {
        $data = $request->validate([
            'items'             => 'required|array',
            'items.*.item_id'   => 'required|exists:order_items,id',
            'items.*.received'  => 'required|integer|min:0',
        ]);

        $allReceived = true;
        $anyReceived = false;

        foreach ($data['items'] as $row) {
            $item = OrderItem::find($row['item_id']);
            if (!$item || $item->purchase_order_id !== $order->id) continue;

            $qty = min($row['received'], $item->quantity_ordered - $item->quantity_received);
            if ($qty <= 0) continue;

            $anyReceived = true;
            $product     = $item->product;
            $before      = $product->quantity;
            $after       = $before + $qty;

            $product->update(['quantity' => $after]);
            $item->increment('quantity_received', $qty);

            StockTransaction::create([
                'product_id'        => $product->id,
                'user_id'           => auth()->id(),
                'purchase_order_id' => $order->id,
                'type'              => 'in',
                'quantity'          => $qty,
                'quantity_before'   => $before,
                'quantity_after'    => $after,
                'unit_cost'         => $item->unit_price,
                'reason'            => "Received against {$order->po_number}",
                'transaction_date'  => now(),
            ]);

            app(\App\Services\AlertService::class)->checkProduct($product->fresh());

            if ($item->fresh()->quantity_received < $item->quantity_ordered) {
                $allReceived = false;
            }
        }

        if ($anyReceived) {
            $order->update([
                'status'        => $allReceived ? 'received' : 'partial',
                'received_date' => $allReceived ? now() : null,
            ]);
        }

        return redirect()->route('orders.show', $order)->with('success', 'Stock received successfully.');
    }

    public function cancel(PurchaseOrder $order)
    {
        if ($order->status === 'received') {
            return back()->with('error', 'Cannot cancel a received order.');
        }
        $order->update(['status' => 'cancelled']);
        return back()->with('success', 'Order cancelled.');
    }
}
