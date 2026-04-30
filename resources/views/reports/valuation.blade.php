@extends('layouts.app')
@section('title','Stock Valuation')
@section('header-actions')
<a href="{{ route('reports.movement') }}" class="btn btn-secondary btn-sm">Movement</a>
<a href="{{ route('reports.suppliers') }}" class="btn btn-secondary btn-sm">Suppliers</a>
@endsection
@section('content')
<div class="grid grid-cols-2 gap-4 mb-6">
  <div class="stat-card border-t-2 border-t-emerald-500">
    <div class="form-label mb-2">Total Cost Value</div>
    <div class="text-3xl font-bold font-mono text-emerald-400">${{ number_format($totalCostValue,2) }}</div>
    <div class="text-xs text-gray-500 mt-1">At cost price</div>
  </div>
  <div class="stat-card border-t-2 border-t-cyan-500">
    <div class="form-label mb-2">Total Retail Value</div>
    <div class="text-3xl font-bold font-mono text-cyan-400">${{ number_format($totalRetailValue,2) }}</div>
    <div class="text-xs text-gray-500 mt-1">At selling price</div>
  </div>
</div>

<div class="mb-4 card overflow-hidden">
  <div class="card-header"><span class="card-title">By Category</span></div>
  <table>
    <thead><tr><th>Category</th><th>Cost Value</th><th>Retail Value</th><th>Margin</th></tr></thead>
    <tbody>
      @foreach($byCategory as $cat)
      @php $margin = $cat->retail_value > 0 ? round(($cat->retail_value - $cat->cost_value) / $cat->retail_value * 100,1) : 0; @endphp
      <tr>
        <td class="font-medium">{{ $cat->name }}</td>
        <td class="font-mono text-emerald-400">${{ number_format($cat->cost_value,0) }}</td>
        <td class="font-mono text-cyan-400">${{ number_format($cat->retail_value,0) }}</td>
        <td><span class="badge {{ $margin > 30 ? 'badge-success' : 'badge-warning' }}">{{ $margin }}%</span></td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

<div class="card overflow-hidden">
  <div class="card-header"><span class="card-title">Product Breakdown ({{ $products->count() }} items)</span></div>
  <table>
    <thead><tr><th>Product</th><th>Category</th><th>Qty</th><th>Cost Price</th><th>Stock Value</th><th>% of Total</th></tr></thead>
    <tbody>
      @forelse($products as $product)
      @php $sv = $product->quantity * $product->cost_price; $pct = $totalCostValue > 0 ? round($sv / $totalCostValue * 100, 1) : 0; @endphp
      <tr>
        <td><div class="font-medium">{{ $product->name }}</div><div class="text-xs text-gray-500 font-mono">{{ $product->sku }}</div></td>
        <td class="text-gray-400 text-sm">{{ $product->category->name }}</td>
        <td class="font-mono">{{ number_format($product->quantity) }} {{ $product->unit }}</td>
        <td class="font-mono">${{ number_format($product->cost_price,2) }}</td>
        <td class="font-mono font-semibold text-emerald-400">${{ number_format($sv,2) }}</td>
        <td>
          <div class="flex items-center gap-2">
            <div class="w-16 h-1.5 rounded-full bg-gray-700 overflow-hidden"><div class="h-full bg-emerald-500 rounded-full" style="width:{{ min(100,$pct) }}%"></div></div>
            <span class="text-xs font-mono text-gray-400">{{ $pct }}%</span>
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="6" class="text-center py-10 text-gray-500">No data</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
