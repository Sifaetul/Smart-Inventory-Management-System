@extends('layouts.app')
@section('title', 'Stock Movements')

@section('topbar-actions')
    @can('stock.adjust')
    <button onclick="document.getElementById('quickAdjustModal').classList.remove('hidden')"
            class="btn btn-primary btn-sm">+ Adjust Stock</button>
    @endcan
@endsection

@section('content')
<div class="table-wrap">
    <div class="px-4 py-3 border-b border-gray-800">
        <form method="GET" class="flex items-center gap-3 flex-wrap">
            <div class="flex items-center gap-2 bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 max-w-xs flex-1">
                <span class="text-gray-500 text-sm">🔍</span>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Reference number…"
                       class="bg-transparent text-sm text-gray-200 placeholder-gray-500 outline-none w-full">
            </div>
            <select name="type" class="form-select w-auto text-sm py-2">
                <option value="">All Types</option>
                @foreach(['in','out','adjustment','transfer','return','damage'] as $t)
                <option value="{{ $t }}" {{ request('type') === $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                @endforeach
            </select>
            <input type="date" name="from" value="{{ request('from', now()->subMonth()->toDateString()) }}" class="form-select text-sm py-2">
            <input type="date" name="to"   value="{{ request('to',   now()->toDateString()) }}"            class="form-select text-sm py-2">
            <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
        </form>
    </div>

    <table>
        <thead>
            <tr><th>Reference</th><th>Product</th><th>Type</th><th>Change</th><th>Before → After</th><th>User</th><th>Date</th><th>Reason</th></tr>
        </thead>
        <tbody>
            @forelse($transactions as $tx)
            @php
                $typeClasses = ['in'=>'badge-success','out'=>'badge-danger','adjustment'=>'badge-purple','damage'=>'badge-warning','return'=>'badge-info','transfer'=>'badge-info'];
                $typeLabels  = ['in'=>'↑ IN','out'=>'↓ OUT','adjustment'=>'✱ ADJ','damage'=>'⚠ DMG','return'=>'↩ RTN','transfer'=>'↔ TRF'];
            @endphp
            <tr>
                <td class="font-mono text-sky-400 text-xs">{{ $tx->reference_number }}</td>
                <td>
                    <a href="{{ route('products.show', $tx->product) }}" class="hover:text-sky-400">{{ $tx->product->name }}</a>
                    <div class="text-[10px] text-gray-500 font-mono">{{ $tx->product->sku }}</div>
                </td>
                <td><span class="badge {{ $typeClasses[$tx->type] ?? 'badge-gray' }}">{{ $typeLabels[$tx->type] ?? $tx->type }}</span></td>
                <td class="font-mono text-sm {{ $tx->quantity > 0 ? 'text-emerald-400' : 'text-red-400' }}">
                    {{ $tx->quantity > 0 ? '+' : '' }}{{ $tx->quantity }}
                </td>
                <td class="font-mono text-xs text-gray-400">{{ $tx->quantity_before }} → {{ $tx->quantity_after }}</td>
                <td class="text-sm">{{ $tx->user->name }}</td>
                <td class="font-mono text-xs">{{ $tx->transaction_date->format('Y-m-d H:i') }}</td>
                <td class="text-xs text-gray-400 max-w-[180px] truncate" title="{{ $tx->reason }}">{{ $tx->reason }}</td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center py-12 text-gray-500">No transactions found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t border-gray-800">{{ $transactions->withQueryString()->links() }}</div>
</div>
@endsection

{{-- Quick Adjust Modal --}}
<div id="quickAdjustModal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center backdrop-blur-sm">
  <div class="bg-gray-900 border border-gray-700 rounded-xl w-full max-w-md p-6">
    <h2 class="text-base font-bold mb-4">Quick Stock Adjustment</h2>
    <form method="POST" action="{{ route('stock.adjust') }}" class="space-y-4">
      @csrf
      <div>
        <label class="form-label">Product *</label>
        <select name="product_id" required class="form-select w-full">
          <option value="">Select product…</option>
          @foreach(\App\Models\Product::where('is_active',true)->orderBy('name')->get() as $p)
          <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->sku }}) — {{ $p->quantity }} {{ $p->unit }}</option>
          @endforeach
        </select>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="form-label">Type *</label>
          <select name="type" required class="form-select w-full">
            @foreach(['in'=>'Stock In','out'=>'Stock Out','adjustment'=>'Adjustment','damage'=>'Damage','return'=>'Return','transfer'=>'Transfer'] as $v=>$l)
            <option value="{{ $v }}">{{ $l }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="form-label">Quantity *</label>
          <input type="number" name="quantity" required min="1" class="form-input">
        </div>
      </div>
      <div>
        <label class="form-label">Reason *</label>
        <textarea name="reason" required rows="2" class="form-textarea"></textarea>
      </div>
      <div class="flex gap-3 justify-end pt-2">
        <button type="button" onclick="document.getElementById('quickAdjustModal').classList.add('hidden')" class="btn btn-secondary btn-sm">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm">Apply Adjustment</button>
      </div>
    </form>
  </div>
</div>
