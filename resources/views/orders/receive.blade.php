@extends('layouts.app')
@section('title','Receive Stock — '.$order->po_number)
@section('header-actions')
<a href="{{ route('orders.show',$order) }}" class="btn btn-secondary btn-sm">← Back to Order</a>
@endsection
@section('content')
<div class="max-w-3xl">
<form method="POST" action="{{ route('orders.receive.process',$order) }}">
@csrf
<div class="card mb-4">
  <div class="card-header">
    <span class="card-title">📥 Receive Items for {{ $order->po_number }}</span>
    <span class="badge badge-info">{{ ucfirst($order->status) }}</span>
  </div>
  <table>
    <thead><tr><th>Product</th><th>Ordered</th><th>Already Received</th><th>Receiving Now</th></tr></thead>
    <tbody>
      @foreach($order->items as $item)
      <input type="hidden" name="items[{{ $loop->index }}][item_id]" value="{{ $item->id }}">
      @php $remaining = $item->quantity_ordered - $item->quantity_received; @endphp
      <tr>
        <td>
          <div class="font-medium text-sm">{{ $item->product->name }}</div>
          <div class="text-xs text-gray-500 font-mono">{{ $item->product->sku }}</div>
        </td>
        <td class="font-mono">{{ $item->quantity_ordered }}</td>
        <td class="font-mono text-yellow-400">{{ $item->quantity_received }}</td>
        <td>
          @if($remaining > 0)
          <input type="number" name="items[{{ $loop->index }}][received]"
            value="{{ $remaining }}" min="0" max="{{ $remaining }}"
            class="w-24 bg-gray-800 border border-gray-700 rounded px-2 py-1 text-sm font-mono outline-none focus:border-cyan-500">
          <span class="text-xs text-gray-500 ml-1">/ {{ $remaining }} remaining</span>
          @else
          <span class="badge badge-success">✓ Complete</span>
          <input type="hidden" name="items[{{ $loop->index }}][received]" value="0">
          @endif
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
<div class="flex gap-3">
  <button type="submit" class="btn btn-primary btn-md">📥 Confirm Receipt</button>
  <a href="{{ route('orders.show',$order) }}" class="btn btn-secondary btn-md">Cancel</a>
</div>
</form>
</div>
@endsection
