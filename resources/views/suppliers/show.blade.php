@extends('layouts.app')
@section('title', $supplier->name)
@section('topbar-actions')
  <a href="{{ route('suppliers.index') }}" class="btn btn-secondary btn-sm">← Suppliers</a>
  @can('suppliers.edit')<a href="{{ route('suppliers.edit',$supplier) }}" class="btn btn-secondary btn-sm">✏ Edit</a>@endcan
@endsection
@section('content')
<div class="grid grid-cols-3 gap-5">
  <div class="col-span-2 space-y-5">
    <div class="card">
      <div class="card-header">
        <div><div class="card-title">{{ $supplier->name }}</div><div class="text-xs text-gray-500 font-mono">{{ $supplier->code }}</div></div>
        <span class="badge {{ $supplier->status==='active'?'badge-success':($supplier->status==='blacklisted'?'badge-danger':'badge-gray') }}">{{ ucfirst($supplier->status) }}</span>
      </div>
      <div class="card-body grid grid-cols-2 gap-3 text-sm">
        <div><div class="form-label">Contact</div><div>{{ $supplier->contact_person??'—' }}</div></div>
        <div><div class="form-label">Email</div><div>{{ $supplier->email??'—' }}</div></div>
        <div><div class="form-label">Phone</div><div>{{ $supplier->phone??'—' }}</div></div>
        <div><div class="form-label">Country</div><div>{{ $supplier->country??'—' }}</div></div>
        <div><div class="form-label">Payment Terms</div><div class="font-mono">{{ $supplier->payment_terms }} days</div></div>
        <div><div class="form-label">Credit Limit</div><div class="font-mono">${{ number_format($supplier->credit_limit,2) }}</div></div>
      </div>
    </div>
    <div class="card">
      <div class="card-header"><span class="card-title">🛒 Recent Purchase Orders</span></div>
      <table>
        <thead><tr><th>PO Number</th><th>Total</th><th>Date</th><th>Status</th></tr></thead>
        <tbody>
          @forelse($supplier->purchaseOrders as $po)
          <tr>
            <td class="font-mono text-sky-400 text-xs"><a href="{{ route('orders.show',$po) }}" class="hover:underline">{{ $po->po_number }}</a></td>
            <td class="font-mono">${{ number_format($po->total_amount,2) }}</td>
            <td class="font-mono text-xs">{{ $po->order_date->format('Y-m-d') }}</td>
            <td><span class="badge {{ $po->status==='received'?'badge-success':($po->status==='cancelled'?'badge-danger':'badge-warning') }}">{{ ucfirst($po->status) }}</span></td>
          </tr>
          @empty<tr><td colspan="4" class="text-center py-6 text-gray-500">No orders yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  <div class="space-y-5">
    <div class="card"><div class="card-header"><span class="card-title">📊 Stats</span></div>
      <div class="card-body space-y-3 text-sm">
        <div class="flex justify-between"><span class="text-gray-400">Total Orders</span><span class="font-mono font-semibold">{{ $supplier->purchaseOrders->count() }}</span></div>
        <div class="flex justify-between"><span class="text-gray-400">Total Spent</span><span class="font-mono font-semibold text-emerald-400">${{ number_format($supplier->purchaseOrders->sum('total_amount'),0) }}</span></div>
      </div>
    </div>
  </div>
</div>
@endsection
