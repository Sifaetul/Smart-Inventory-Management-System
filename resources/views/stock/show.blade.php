@extends('layouts.app')
@section('title','Transaction Detail')
@section('topbar-actions')<a href="{{ route('stock.index') }}" class="btn btn-secondary btn-sm">← Stock Movements</a>@endsection
@section('content')
<div class="max-w-2xl mx-auto card">
  <div class="card-header"><span class="card-title font-mono">{{ $transaction->reference_number }}</span></div>
  <div class="card-body grid grid-cols-2 gap-4 text-sm">
    <div><div class="form-label">Product</div><a href="{{ route('products.show',$transaction->product) }}" class="text-sky-400 hover:underline">{{ $transaction->product->name }}</a></div>
    <div><div class="form-label">Type</div><span class="badge {{ ['in'=>'badge-success','out'=>'badge-danger','adjustment'=>'badge-purple','damage'=>'badge-warning','return'=>'badge-info','transfer'=>'badge-info'][$transaction->type]??'badge-gray' }}">{{ ucfirst($transaction->type) }}</span></div>
    <div><div class="form-label">Quantity Change</div><span class="font-mono font-bold {{ $transaction->quantity>0?'text-emerald-400':'text-red-400' }}">{{ $transaction->quantity>0?'+':'' }}{{ $transaction->quantity }}</span></div>
    <div><div class="form-label">Before → After</div><span class="font-mono">{{ $transaction->quantity_before }} → {{ $transaction->quantity_after }}</span></div>
    <div><div class="form-label">User</div><div>{{ $transaction->user->name }}</div></div>
    <div><div class="form-label">Date</div><div class="font-mono">{{ $transaction->transaction_date->format('Y-m-d H:i:s') }}</div></div>
    @if($transaction->purchaseOrder)<div><div class="form-label">Purchase Order</div><a href="{{ route('orders.show',$transaction->purchaseOrder) }}" class="text-sky-400 font-mono hover:underline">{{ $transaction->purchaseOrder->po_number }}</a></div>@endif
    <div class="col-span-2"><div class="form-label">Reason</div><div>{{ $transaction->reason??'—' }}</div></div>
    @if($transaction->notes)<div class="col-span-2"><div class="form-label">Notes</div><div class="text-gray-300">{{ $transaction->notes }}</div></div>@endif
  </div>
</div>
@endsection
