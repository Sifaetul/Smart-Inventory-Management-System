<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::query();
        if ($s = $request->search) {
            $query->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%");
        }
        if ($status = $request->status) {
            $query->where('status', $status);
        }
        $suppliers = $query->orderBy('name')->paginate(20);
        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'email'          => 'required|email|unique:suppliers,email',
            'phone'          => 'nullable|string|max:50',
            'address'        => 'nullable|string',
            'city'           => 'nullable|string|max:100',
            'country'        => 'nullable|string|max:100',
            'credit_limit'   => 'required|numeric|min:0',
            'payment_terms'  => 'required|integer|min:0',
            'notes'          => 'nullable|string',
        ]);

        Supplier::create(array_merge($data, ['status' => 'active']));
        return redirect()->route('suppliers.index')->with('success', 'Supplier created.');
    }

    public function show(Supplier $supplier)
    {
        $supplier->load('purchaseOrders');
        $stats = [
            'total_orders'  => $supplier->purchaseOrders()->count(),
            'total_spend'   => $supplier->purchaseOrders()->where('status', 'received')->sum('total_amount'),
            'pending_orders' => $supplier->purchaseOrders()->whereIn('status', ['pending', 'approved', 'ordered'])->count(),
        ];
        return view('suppliers.show', compact('supplier', 'stats'));
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'email'          => 'required|email|unique:suppliers,email,'.$supplier->id,
            'phone'          => 'nullable|string|max:50',
            'address'        => 'nullable|string',
            'city'           => 'nullable|string|max:100',
            'country'        => 'nullable|string|max:100',
            'credit_limit'   => 'required|numeric|min:0',
            'payment_terms'  => 'required|integer|min:0',
            'status'         => 'required|in:active,inactive',
            'notes'          => 'nullable|string',
        ]);

        $supplier->update($data);
        return redirect()->route('suppliers.show', $supplier)->with('success', 'Supplier updated.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->update(['status' => 'inactive']);
        return redirect()->route('suppliers.index')->with('success', 'Supplier deactivated.');
    }
}
