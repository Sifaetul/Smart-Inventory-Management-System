@extends('layouts.app')
@section('title','Stock Movement Report')
@section('header-actions')
<a href="{{ route('reports.valuation') }}" class="btn btn-secondary btn-sm">Valuation</a>
<a href="{{ route('reports.suppliers') }}" class="btn btn-secondary btn-sm">Suppliers</a>
@endsection
@section('content')
<div class="card mb-6">
  <div class="card-header"><span class="card-title">Filter</span></div>
  <form method="GET" class="flex items-center gap-3 p-4">
    <div>
      <label class="form-label">From</label>
      <input type="date" name="from" value="{{ $from }}" class="form-input w-40">
    </div>
    <div>
      <label class="form-label">To</label>
      <input type="date" name="to" value="{{ $to }}" class="form-input w-40">
    </div>
    <div>
      <label class="form-label">Type</label>
      <select name="type" class="form-select">
        <option value="">All Types</option>
        @foreach(['in','out','adjustment','transfer','return','damage'] as $t)
        <option value="{{ $t }}" {{ request('type')===$t?'selected':'' }}>{{ ucfirst($t) }}</option>
        @endforeach
      </select>
    </div>
    <div class="pt-5"><button type="submit" class="btn btn-primary btn-sm">Filter</button></div>
  </form>
</div>

@if($summary->count())
<div class="grid grid-cols-3 gap-4 mb-6">
  @foreach($summary as $type => $row)
  @php $cls=['in'=>'text-emerald-400','out'=>'text-red-400','adjustment'=>'text-purple-400','damage'=>'text-yellow-400','return'=>'text-sky-400','transfer'=>'text-cyan-400'][$type]??'text-gray-400'; @endphp
  <div class="stat-card">
    <div class="form-label mb-1">{{ ucfirst($type) }}</div>
    <div class="text-2xl font-bold font-mono {{ $cls }}">{{ number_format($row->total_qty) }}</div>
    <div class="text-xs text-gray-500">{{ $row->count }} transactions</div>
  </div>
  @endforeach
</div>
@endif

<div class="table-wrap">
  <table>
    <thead><tr><th>Reference</th><th>Product</th><th>Type</th><th>Change</th><th>Before → After</th><th>User</th><th>Date</th></tr></thead>
    <tbody>
      @forelse($movements as $tx)
      @php $typeClasses=['in'=>'badge-success','out'=>'badge-danger','adjustment'=>'badge-purple','damage'=>'badge-warning','return'=>'badge-info','transfer'=>'badge-info'];$typeLabels=['in'=>'↑ IN','out'=>'↓ OUT','adjustment'=>'✱ ADJ','damage'=>'⚠ DMG','return'=>'↩ RTN','transfer'=>'↔ TRF']; @endphp
      <tr>
        <td class="font-mono text-sky-400 text-xs">{{ $tx->reference_number }}</td>
        <td><a href="{{ route('products.show',$tx->product) }}" class="hover:text-sky-400">{{ $tx->product->name }}</a><div class="text-xs text-gray-500 font-mono">{{ $tx->product->sku }}</div></td>
        <td><span class="badge {{ $typeClasses[$tx->type]??'badge-gray' }}">{{ $typeLabels[$tx->type]??$tx->type }}</span></td>
        <td class="font-mono {{ $tx->quantity>0?'text-emerald-400':'text-red-400' }}">{{ $tx->quantity>0?'+':'' }}{{ $tx->quantity }}</td>
        <td class="font-mono text-xs text-gray-400">{{ $tx->quantity_before }} → {{ $tx->quantity_after }}</td>
        <td class="text-sm">{{ $tx->user->name }}</td>
        <td class="font-mono text-xs">{{ $tx->transaction_date->format('Y-m-d H:i') }}</td>
      </tr>
      @empty
      <tr><td colspan="7" class="text-center py-10 text-gray-500">No transactions in this period.</td></tr>
      @endforelse
    </tbody>
  </table>
  <div class="px-4 py-3 border-t border-gray-800">{{ $movements->withQueryString()->links() }}</div>
</div>
@endsection
