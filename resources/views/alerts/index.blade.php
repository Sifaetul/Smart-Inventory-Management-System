@extends('layouts.app')
@section('title', 'Stock Alerts')

@section('topbar-actions')
    <form method="POST" action="{{ route('alerts.read-all') }}">
        @csrf
        <button type="submit" class="btn btn-secondary btn-sm">✓ Mark All Resolved</button>
    </form>
@endsection

@section('content')
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="stat-card border-t-2 border-t-red-500">
        <div class="text-xs text-gray-500 uppercase tracking-wider mb-2">Critical</div>
        <div class="text-3xl font-bold font-mono text-red-400">{{ $alerts->where('severity','critical')->count() }}</div>
    </div>
    <div class="stat-card border-t-2 border-t-amber-500">
        <div class="text-xs text-gray-500 uppercase tracking-wider mb-2">Warnings</div>
        <div class="text-3xl font-bold font-mono text-amber-400">{{ $alerts->where('severity','warning')->count() }}</div>
    </div>
    <div class="stat-card border-t-2 border-t-sky-500">
        <div class="text-xs text-gray-500 uppercase tracking-wider mb-2">Info</div>
        <div class="text-3xl font-bold font-mono text-sky-400">{{ $alerts->where('severity','info')->count() }}</div>
    </div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">🔔 Unresolved Alerts ({{ $alerts->count() }})</span></div>
    <div class="divide-y divide-gray-800">
        @forelse($alerts as $alert)
        <div class="flex items-start gap-4 px-5 py-4 hover:bg-gray-800/30">
            <div class="mt-1 w-2.5 h-2.5 rounded-full flex-shrink-0
                {{ $alert->severity === 'critical' ? 'bg-red-400 shadow-[0_0_6px_#f87171]' : ($alert->severity === 'warning' ? 'bg-amber-400' : 'bg-sky-400') }}">
            </div>
            <div class="flex-1">
                <div class="text-sm text-gray-200">{{ $alert->message }}</div>
                <div class="flex items-center gap-3 mt-1">
                    <span class="badge {{ $alert->severity === 'critical' ? 'badge-danger' : ($alert->severity === 'warning' ? 'badge-warning' : 'badge-info') }} text-[10px]">
                        {{ ucfirst($alert->severity) }}
                    </span>
                    <span class="text-[11px] text-gray-500 font-mono">{{ $alert->created_at->diffForHumans() }}</span>
                    @if($alert->product)
                    <a href="{{ route('products.show', $alert->product) }}"
                       class="text-[11px] text-sky-400 hover:text-sky-300">View product →</a>
                    @endif
                </div>
            </div>
            <div class="flex gap-2">
                @if($alert->type === 'low_stock' || $alert->type === 'out_of_stock')
                <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">🛒 Order</a>
                @endif
                <form method="POST" action="{{ route('alerts.resolve', $alert) }}">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm">✓ Resolve</button>
                </form>
            </div>
        </div>
        @empty
        <div class="px-5 py-12 text-center text-gray-500">
            <div class="text-4xl mb-3">✓</div>
            <div class="text-sm">No unresolved alerts — warehouse is in good shape!</div>
        </div>
        @endforelse
    </div>
</div>
@endsection
