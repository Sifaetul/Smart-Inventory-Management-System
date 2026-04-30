@extends('layouts.app')
@section('title','Products')
@section('header-actions')
@can('products.create')
<a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">+ Add Product</a>
@endcan
@endsection
@section('content')
<div class="card">
    <form method="GET" class="flex items-center flex-wrap gap-3 p-4" style="border-bottom:1px solid var(--border)">
        <div class="flex items-center gap-2 rounded-lg px-3 py-2 flex-1 max-w-xs" style="background:var(--input);border:1px solid var(--border)">
            <span style="color:var(--text3)">🔍</span>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, SKU, barcode…"
                class="bg-transparent outline-none text-sm flex-1" style="color:var(--text)">
        </div>
        <select name="category_id" class="form-select text-sm py-2">
            <option value="">All Categories</option>
            @foreach($categories as $id => $name)
            <option value="{{ $id }}" {{ request('category_id')==$id?'selected':'' }}>{{ $name }}</option>
            @endforeach
        </select>
        <select name="stock_status" class="form-select text-sm py-2">
            <option value="">All Stock</option>
            <option value="out" {{ request('stock_status')=='out'?'selected':'' }}>Out of Stock</option>
            <option value="low" {{ request('stock_status')=='low'?'selected':'' }}>Low Stock</option>
            <option value="over" {{ request('stock_status')=='over'?'selected':'' }}>Overstock</option>
        </select>
        <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
        @if(request()->hasAny(['search','category_id','stock_status']))
        <a href="{{ route('products.index') }}" class="text-xs" style="color:var(--text3)">✕ Clear</a>
        @endif
    </form>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Category</th>
                <th>Stock</th>
                <th>Location</th>
                <th>Unit Price</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            @php
                $pct = $product->max_stock_level>0 ? min(100,round($product->quantity/$product->max_stock_level*100)) : 0;
                $barColor = match($product->stock_status){
                    'out_of_stock' => '#ef4444',
                    'low_stock'    => '#facc15',
                    default        => '#10b981'
                };
            @endphp
            <tr>
                <td>
                    <div class="font-medium text-sm" style="color:var(--text)">{{ $product->name }}</div>
                    <div class="text-xs font-mono" style="color:var(--text3)">{{ $product->sku }}</div>
                </td>
                <td style="color:var(--text2)">{{ $product->category->name }}</td>
                <td>
                    <div class="flex items-center gap-2">
                        <div class="w-16 h-1.5 rounded-full overflow-hidden" style="background:var(--border)">
                            <div class="h-full rounded-full" style="width:{{ $pct }}%;background:{{ $barColor }}"></div>
                        </div>
                        <span class="text-sm font-mono" style="color:{{ $product->quantity<=0 ? '#f87171' : 'var(--text)' }}">
                            {{ number_format($product->quantity) }} {{ $product->unit }}
                        </span>
                    </div>
                </td>
                <td class="text-xs font-mono" style="color:var(--text3)">{{ $product->location ?? '—' }}</td>
                <td class="text-sm font-mono" style="color:var(--text2)">${{ number_format($product->unit_price,2) }}</td>
                <td>
                    @if($product->stock_status === 'out_of_stock')
                        <span class="badge badge-danger">✗ Out</span>
                    @elseif($product->stock_status === 'low_stock')
                        <span class="badge badge-warning">⚠ Low</span>
                    @elseif($product->stock_status === 'overstock')
                        <span class="badge badge-info">↑ Over</span>
                    @else
                        <span class="badge badge-success">● OK</span>
                    @endif
                </td>
                <td>
                    <div class="flex items-center gap-1.5 justify-end">
                        <a href="{{ route('products.show',$product) }}" class="btn btn-secondary btn-sm">View</a>
                        @can('products.edit')
                        <a href="{{ route('products.edit',$product) }}" class="btn btn-secondary btn-sm">Edit</a>
                        @endcan
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center py-12 text-sm" style="color:var(--text3)">No products found</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 flex items-center justify-between text-xs" style="border-top:1px solid var(--border);color:var(--text3)">
        <span>{{ $products->total() }} products</span>
        {{ $products->withQueryString()->links() }}
    </div>
</div>
@endsection