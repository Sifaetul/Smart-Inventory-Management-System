@extends('layouts.app')
@section('title',$product->name)
@section('header-actions')
    @can('products.edit')
    <a href="{{ route('products.edit',$product) }}" class="btn btn-secondary btn-sm">Edit</a>
    @endcan
    @can('products.delete')
    <form method="POST" action="{{ route('products.destroy',$product) }}" onsubmit="return confirm('Delete this product?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
    </form>
    @endcan
    <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">← Back</a>
@endsection
@section('content')
<div class="grid grid-cols-3 gap-6">
    <div class="col-span-2 space-y-5">
        <div class="card p-6">
            <div class="flex items-start justify-between mb-5">
                <div>
                    <h2 class="text-xl font-bold" style="color:var(--text)">{{ $product->name }}</h2>
                    <div class="text-sm font-mono mt-1" style="color:var(--text3)">
                        Product Code: {{ $product->sku }}{{ $product->barcode ? ' · Barcode: '.$product->barcode : '' }}
                    </div>
                </div>
                @php $badge = match($product->stock_status){
                    'out_of_stock'=>['text-red-400','bg-red-500/10','✗ Out of Stock'],
                    'low_stock'=>['text-yellow-400','bg-yellow-400/10','⚠ Low Stock'],
                    'overstock'=>['text-blue-400','bg-blue-400/10','↑ Overstock'],
                    default=>['text-emerald-400','bg-emerald-500/10','● Normal']
                }; @endphp
                <span class="px-3 py-1 rounded-lg text-sm font-semibold {{ $badge[0] }} {{ $badge[1] }}">{{ $badge[2] }}</span>
            </div>
            <div class="grid grid-cols-3 gap-4 mb-5">
                <div class="rounded-lg p-4 text-center" style="background:var(--input)">
                    <div class="text-3xl font-bold font-mono {{ $product->quantity<=0?'text-red-400':'text-emerald-400' }}">{{ number_format($product->quantity) }}</div>
                    <div class="text-xs mt-1" style="color:var(--text3)">Current Stock ({{ $product->unit }})</div>
                </div>
                <div class="rounded-lg p-4 text-center" style="background:var(--input)">
                    <div class="text-2xl font-bold font-mono" style="color:var(--text)">${{ number_format($product->unit_price,2) }}</div>
                    <div class="text-xs mt-1" style="color:var(--text3)">Selling Price</div>
                </div>
                <div class="rounded-lg p-4 text-center" style="background:var(--input)">
                    <div class="text-2xl font-bold font-mono text-emerald-400">${{ number_format($product->quantity * $product->unit_price, 2) }}</div>
                    <div class="text-xs mt-1" style="color:var(--text3)">Total Stock Value</div>
                </div>
            </div>
            @if($product->description)
            <p class="text-sm leading-relaxed" style="color:var(--text2)">{{ $product->description }}</p>
            @endif
        </div>

        <div class="card">
            <div class="card-header">
                <span class="card-title">Recent Transactions</span>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Type</th>
                        <th>Qty</th>
                        <th>By</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentTransactions as $txn)
                    <tr>
                        <td class="text-xs font-mono" style="color:#22d3ee">{{ $txn->reference_number }}</td>
                        <td class="text-xs" style="color:var(--text2)">{{ strtoupper($txn->type) }}</td>
                        <td class="text-sm font-mono {{ $txn->quantity>0?'text-emerald-400':'text-red-400' }}">{{ $txn->quantity>0?'+':'' }}{{ $txn->quantity }}</td>
                        <td class="text-xs" style="color:var(--text2)">{{ $txn->user->name }}</td>
                        <td class="text-xs font-mono" style="color:var(--text3)">{{ $txn->transaction_date->format('Y-m-d H:i') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-6 text-sm" style="color:var(--text3)">No transactions yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="space-y-5">
        <div class="card p-5">
            <h3 class="font-semibold text-sm mb-4" style="color:var(--text)">Product Details</h3>
            @foreach([
                ['Category', $product->category->name],
                ['Location', $product->location ?? '—'],
                ['Unit', $product->unit],
                ['Low Stock At', $product->min_stock_level.' '.$product->unit],
                ['Reorder At', $product->reorder_point.' '.$product->unit],
                ['Max Qty', $product->max_stock_level.' '.$product->unit],
                ['Cost Price', '$'.number_format($product->cost_price,2)],
                ['Selling Price', '$'.number_format($product->unit_price,2)],
            ] as [$k,$v])
            <div class="flex items-center justify-between py-2" style="border-bottom:1px solid var(--border)">
                <span class="text-xs" style="color:var(--text3)">{{ $k }}</span>
                <span class="text-xs font-medium font-mono" style="color:var(--text)">{{ $v }}</span>
            </div>
            @endforeach
        </div>

        @can('stock.adjust')
        <div class="card p-5">
            <h3 class="font-semibold text-sm mb-4" style="color:var(--text)">Adjust Stock</h3>
            <form method="POST" action="{{ route('stock.adjust',$product) }}" class="space-y-3">
                @csrf
                <div>
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select w-full">
                        @foreach(['in'=>'Stock In','out'=>'Stock Out','adjustment'=>'Adjustment','damage'=>'Damage','return'=>'Return','transfer'=>'Transfer'] as $v=>$l)
                        <option value="{{ $v }}">{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Quantity *</label>
                    <input type="number" name="quantity" min="1" required class="form-input font-mono">
                </div>
                <div>
                    <label class="form-label">Reason *</label>
                    <input type="text" name="reason" required class="form-input">
                </div>
                <button type="submit" class="btn btn-primary btn-md w-full justify-center">Save Adjustment</button>
            </form>
        </div>
        @endcan
    </div>
</div>
@endsection