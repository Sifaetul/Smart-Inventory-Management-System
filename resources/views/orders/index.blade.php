@extends('layouts.app')
@section('title','Purchase Orders')
@section('header-actions')
@can('orders.create')
<a href="{{ route('orders.create') }}" class="inline-flex items-center gap-1.5 bg-cyan-400 hover:bg-cyan-300 text-black text-xs font-semibold px-3 py-2 rounded-lg">+ New Order</a>
@endcan
@endsection
@section('content')
<div class="bg-gray-900 border border-gray-800 rounded-xl overflow-hidden">
    <form method="GET" class="flex items-center gap-3 p-4 border-b border-gray-800">
        <div class="flex items-center gap-2 bg-gray-800 border border-gray-700 rounded-lg px-3 py-2">
            <span class="text-gray-500 text-sm">🔍</span>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="PO number..." class="bg-transparent outline-none text-sm text-gray-200 placeholder-gray-600 w-40">
        </div>
        <select name="status" class="bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm text-gray-300 outline-none">
            <option value="">All Status</option>
            @foreach(['draft','pending','approved','ordered','partial','received','cancelled'] as $s)
            <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-gray-700 hover:bg-gray-600 text-gray-200 text-xs px-3 py-2 rounded-lg">Filter</button>
    </form>
    <table class="w-full">
        <thead class="bg-gray-800 border-b border-gray-700">
            <tr>
                <th class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 px-4 py-3">PO Number</th>
                <th class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 px-4 py-3">Supplier</th>
                <th class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 px-4 py-3">Total</th>
                <th class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 px-4 py-3">Order Date</th>
                <th class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 px-4 py-3">Expected</th>
                <th class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-800">
            @forelse($orders as $order)
            @php
            $statusBadge = match($order->status){
                'draft'    =>'<span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-gray-500/10 text-gray-400">Draft</span>',
                'pending'  =>'<span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-yellow-400/10 text-yellow-400">Pending</span>',
                'approved' =>'<span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-blue-400/10 text-blue-400">Approved</span>',
                'ordered'  =>'<span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-cyan-400/10 text-cyan-400">Ordered</span>',
                'partial'  =>'<span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-orange-400/10 text-orange-400">Partial</span>',
                'received' =>'<span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-500/10 text-emerald-400">Received</span>',
                default    =>'<span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-red-500/10 text-red-400">Cancelled</span>',
            };
            @endphp
            <tr class="hover:bg-gray-800/40 transition-colors">
                <td class="px-4 py-3 text-xs font-mono text-cyan-400">{{ $order->po_number }}</td>
                <td class="px-4 py-3 text-sm">{{ $order->supplier->name }}</td>
                <td class="px-4 py-3 text-sm font-mono">${{ number_format($order->total_amount,2) }}</td>
                <td class="px-4 py-3 text-xs font-mono text-gray-400">{{ $order->order_date->format('Y-m-d') }}</td>
                <td class="px-4 py-3 text-xs font-mono text-gray-400">{{ $order->expected_date?->format('Y-m-d') ?? '—' }}</td>
                <td class="px-4 py-3">{!! $statusBadge !!}</td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-1.5 justify-end">
                        <a href="{{ route('orders.show',$order) }}" class="text-xs text-gray-400 px-2 py-1 bg-gray-800 hover:bg-gray-700 rounded">View</a>
                        @can('orders.approve')
                        @if(in_array($order->status,['draft','pending']))
                        <form method="POST" action="{{ route('orders.approve',$order) }}">@csrf
                            <button type="submit" class="text-xs text-emerald-400 px-2 py-1 bg-emerald-500/10 hover:bg-emerald-500/20 rounded">Approve</button>
                        </form>
                        @endif
                        @endcan
                        @can('orders.receive')
                        @if(in_array($order->status,['approved','ordered','partial']))
                        <a href="{{ route('orders.receive',$order) }}" class="text-xs text-cyan-400 px-2 py-1 bg-cyan-400/10 hover:bg-cyan-400/20 rounded">Receive</a>
                        @endif
                        @endcan
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-4 py-12 text-center text-sm text-gray-600">No purchase orders</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t border-gray-800 flex justify-between items-center text-xs text-gray-500">
        <span>{{ $orders->total() }} orders</span>
        {{ $orders->withQueryString()->links() }}
    </div>
</div>
@endsection