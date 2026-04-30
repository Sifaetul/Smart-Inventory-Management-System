<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\StockTransaction;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->where('is_active', true);

        if ($search = $request->search) {
            $query->search($search);
        }
        if ($cat = $request->category_id) {
            $query->where('category_id', $cat);
        }
        if ($status = $request->stock_status) {
            $query->stockStatus($status);
        }

        $products   = $query->latest()->paginate(20);
        $categories = Category::where('is_active', true)->pluck('name', 'id');

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        $suppliers  = Supplier::where('status', 'active')->get();
        return view('products.create', compact('categories', 'suppliers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'sku'             => 'required|string|unique:products,sku',
            'barcode'         => 'nullable|string|unique:products,barcode',
            'description'     => 'nullable|string',
            'category_id'     => 'required|exists:categories,id',
            'unit_price'      => 'required|numeric|min:0',
            'cost_price'      => 'required|numeric|min:0',
            'unit'            => 'required|string',
            'quantity'        => 'required|integer|min:0',
            'min_stock_level' => 'required|integer|min:0',
            'reorder_point'   => 'required|integer|min:0',
            'max_stock_level' => 'required|integer|min:1',
            'location'        => 'nullable|string',
        ]);

        $product = Product::create(array_merge($data, ['is_active' => true]));

        if ($data['quantity'] > 0) {
            StockTransaction::create([
                'product_id'       => $product->id,
                'user_id'          => auth()->id(),
                'type'             => 'in',
                'quantity'         => $data['quantity'],
                'quantity_before'  => 0,
                'quantity_after'   => $data['quantity'],
                'reason'           => 'Initial stock',
                'transaction_date' => now(),
            ]);
        }

        return redirect()->route('products.index')->with('success', "Product \"{$product->name}\" created.");
    }

    public function show(Product $product)
    {
        $product->load('category');
        $recentTransactions = $product->stockTransactions()->with('user')->latest('transaction_date')->paginate(20);
        return view('products.show', compact('product', 'recentTransactions'));
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->get();
        $suppliers  = Supplier::where('status', 'active')->get();
        return view('products.edit', compact('product', 'categories', 'suppliers'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'sku'             => 'required|string|unique:products,sku,'.$product->id,
            'barcode'         => 'nullable|string|unique:products,barcode,'.$product->id,
            'description'     => 'nullable|string',
            'category_id'     => 'required|exists:categories,id',
            'unit_price'      => 'required|numeric|min:0',
            'cost_price'      => 'required|numeric|min:0',
            'unit'            => 'required|string',
            'min_stock_level' => 'required|integer|min:0',
            'reorder_point'   => 'required|integer|min:0',
            'max_stock_level' => 'required|integer|min:1',
            'location'        => 'nullable|string',
        ]);

        $product->update($data);

        return redirect()->route('products.show', $product)->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        $product->update(['is_active' => false]);
        return redirect()->route('products.index')->with('success', 'Product deactivated.');
    }
}