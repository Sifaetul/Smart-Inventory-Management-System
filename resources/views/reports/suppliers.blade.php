@extends('layouts.app')
@section('title','Supplier Report')
@section('header-actions')
<a href="{{ route('reports.valuation') }}" class="btn btn-secondary btn-sm">Valuation</a>
<a href="{{ route('reports.movement') }}" class="btn btn-secondary btn-sm">Movement</a>
@endsection
@section('content')
<div class="table-wrap">
  <table>
    <thead><tr><th>Supplier</th><th>Status</th><th>Total Orders</th><th>Total Spend</th><th>Credit Limit</th><th>Terms</th><th>Actions</th></tr></thead>
    <tbody>
      @forelse($suppliers as $supplier)
      <tr>
        <td><div class="font-medium">{{ $supplier->name }}</div><div class="text-xs text-gray-400">{{ $supplier->contact_person }}</div></td>
        <td><span class="badge {{ $supplier->status==='active'?'badge-success':'badge-gray' }}">{{ ucfirst($supplier->status) }}</span></td>
        <td class="font-mono">{{ $supplier->purchase_orders_count }}</td>
        <td class="font-mono font-semibold text-emerald-400">${{ number_format($supplier->total_spend ?? 0, 0) }}</td>
        <td class="font-mono">${{ number_format($supplier->credit_limit, 0) }}</td>
        <td class="text-sm text-gray-400">Net {{ $supplier->payment_terms }}d</td>
        <td><a href="{{ route('suppliers.show',$supplier) }}" class="btn btn-secondary btn-sm">View</a></td>
      </tr>
      @empty
      <tr><td colspan="7" class="text-center py-10 text-gray-500">No suppliers.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
