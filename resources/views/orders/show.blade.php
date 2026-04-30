@extends('layouts.app')
@section('title','PO — '.$order->po_number)
@section('header-actions')
<a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">← Back</a>
@if(in_array($order->status,['approved','ordered','partial']))
<a href="{{ route('orders.receive',$order) }}" class="btn btn-primary btn-sm">📥 Receive Stock</a>
@endif
@if(in_array($order->status,['draft','pending']))
<form method="POST" action="{{ route('orders.approve',$order) }}" class="inline">@csrf
  <button class="btn btn-success btn-sm">✓ Approve</button>
</form>
@endif
@if(!in_array($order->status,['received','cancelled']))
<form method="POST" action="{{ route('orders.cancel',$order) }}" class="inline" onsubmit="return confirm('Cancel this order?')">@csrf
  <button class="btn btn-danger btn-sm">✗ Cancel</button>
</form>
@endif
@endsection
@section('content')
<div class="grid grid-cols-3 gap-6">
  <div class="col-span-2 space-y-4">
    <div class="card">
      <div class="card-header"><span class="card-title">Order Items</span></div>
      <table>
        <thead><tr><th>Product</th><th>SKU</th><th>Ordered</th><th>Received</th><th>Unit Price</th><th>Total</th></tr></thead>
        <tbody>
          @foreach($order->items as $item)
          <tr>
            <td class="font-medium">{{ $item->product->name }}</td>
            <td class="font-mono text-xs text-gray-400">{{ $item->product->sku }}</td>
            <td class="font-mono">{{ $item->quantity_ordered }}</td>
            <td class="font-mono {{ $item->quantity_received >= $item->quantity_ordered ? 'text-emerald-400' : 'text-yellow-400' }}">{{ $item->quantity_received }}</td>
            <td class="font-mono">${{ number_format($item->unit_price,2) }}</td>
            <td class="font-mono">${{ number_format($item->total_price,2) }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
      <div class="px-5 py-4 border-t border-gray-800 flex justify-end">
        <div class="space-y-1.5 text-sm w-56">
          <div class="flex justify-between text-gray-400"><span>Subtotal</span><span class="font-mono">${{ number_format($order->subtotal,2) }}</span></div>
          <div class="flex justify-between text-gray-400"><span>Tax</span><span class="font-mono">${{ number_format($order->tax_amount,2) }}</span></div>
          <div class="flex justify-between font-bold text-white pt-1.5 border-t border-gray-700"><span>Total</span><span class="font-mono text-cyan-400 text-base">${{ number_format($order->total_amount,2) }}</span></div>
        </div>
      </div>
    </div>
    @if($order->notes)
    <div class="card p-5"><p class="form-label mb-2">Notes</p><p class="text-sm text-gray-300">{{ $order->notes }}</p></div>
    @endif
  </div>
  <div class="space-y-4">
    <div class="card p-5">
      <p class="form-label mb-3">Order Status</p>
      @php $sm=['draft'=>['badge-gray','Draft'],'pending'=>['badge-warning','Pending'],'approved'=>['badge-info','Approved'],'ordered'=>['badge-info','Ordered'],'partial'=>['badge-warning','Partial'],'received'=>['badge-success','Received'],'cancelled'=>['badge-danger','Cancelled']];[$cls,$lbl]=$sm[$order->status]??['badge-gray',$order->status]; @endphp
      <span class="badge {{ $cls }} text-sm px-3 py-1">{{ $lbl }}</span>
      <div class="mt-4 space-y-2 text-xs">
        <div class="flex justify-between"><span class="text-gray-500">PO Number</span><span class="font-mono text-cyan-400">{{ $order->po_number }}</span></div>
        <div class="flex justify-between"><span class="text-gray-500">Order Date</span><span class="font-mono">{{ $order->order_date->format('Y-m-d') }}</span></div>
        @if($order->expected_date)<div class="flex justify-between"><span class="text-gray-500">Expected</span><span class="font-mono {{ $order->expected_date < now() && !in_array($order->status,['received','cancelled']) ? 'text-red-400' : '' }}">{{ $order->expected_date->format('Y-m-d') }}</span></div>@endif
        @if($order->received_date)<div class="flex justify-between"><span class="text-gray-500">Received</span><span class="font-mono text-emerald-400">{{ $order->received_date->format('Y-m-d') }}</span></div>@endif
        <div class="flex justify-between"><span class="text-gray-500">Created by</span><span>{{ $order->user->name }}</span></div>
        @if($order->approvedBy)<div class="flex justify-between"><span class="text-gray-500">Approved by</span><span>{{ $order->approvedBy->name }}</span></div>@endif
      </div>
    </div>
    <div class="card p-5">
      <p class="form-label mb-3">Supplier</p>
      <div class="font-semibold text-sm">{{ $order->supplier->name }}</div>
      <div class="text-xs text-gray-400 mt-1">{{ $order->supplier->contact_person }}</div>
      <div class="text-xs text-gray-400">{{ $order->supplier->email }}</div>
      <a href="{{ route('suppliers.show',$order->supplier) }}" class="text-xs text-cyan-400 hover:underline mt-2 inline-block">View Supplier →</a>
    </div>
  </div>
</div>
@endsection
