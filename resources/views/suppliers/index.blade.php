@extends('layouts.app')
@section('title','Suppliers')
@section('header-actions')
@can('suppliers.create')
<a href="{{ route('suppliers.create') }}" class="inline-flex items-center gap-1.5 bg-cyan-400 hover:bg-cyan-300 text-black text-xs font-semibold px-3 py-2 rounded-lg">+ Add Supplier</a>
@endcan
@endsection
@section('content')
<div class="bg-gray-900 border border-gray-800 rounded-xl overflow-hidden">
    <form method="GET" class="flex items-center gap-3 p-4 border-b border-gray-800">
        <div class="flex items-center gap-2 bg-gray-800 border border-gray-700 rounded-lg px-3 py-2">
            <span class="text-gray-500 text-sm">🔍</span>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search suppliers..." class="bg-transparent outline-none text-sm text-gray-200 placeholder-gray-600 w-48">
        </div>
        <select name="status" class="bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm text-gray-300 outline-none">
            <option value="">All Status</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>
        <button type="submit" class="bg-gray-700 hover:bg-gray-600 text-gray-200 text-xs px-3 py-2 rounded-lg">Filter</button>
    </form>
    <table class="w-full">
        <thead class="bg-gray-800 border-b border-gray-700">
            <tr>
                <th class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 px-4 py-3">Supplier</th>
                <th class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 px-4 py-3">Contact</th>
                <th class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 px-4 py-3">Country</th>
                <th class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 px-4 py-3">Credit Limit</th>
                <th class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 px-4 py-3">Terms</th>
                <th class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-800">
            @forelse($suppliers as $supplier)
            <tr class="hover:bg-gray-800/40 transition-colors">
                <td class="px-4 py-3"><div class="text-sm font-medium">{{ $supplier->name }}</div><div class="text-xs text-gray-500 font-mono">{{ $supplier->code }}</div></td>
                <td class="px-4 py-3"><div class="text-sm">{{ $supplier->contact_person }}</div><div class="text-xs text-gray-500">{{ $supplier->email }}</div></td>
                <td class="px-4 py-3 text-sm text-gray-400">{{ $supplier->country ?? 'N/A' }}</td>
                <td class="px-4 py-3 text-sm font-mono">${{ number_format($supplier->credit_limit) }}</td>
                <td class="px-4 py-3 text-sm text-gray-400">{{ $supplier->payment_terms }}d</td>
                <td class="px-4 py-3">
                    @if($supplier->status === 'active')<span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-500/10 text-emerald-400">Active</span>
                    @else<span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-gray-500/10 text-gray-400">Inactive</span>
                    @endif
                </td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-1.5 justify-end">
                        <a href="{{ route('suppliers.show',$supplier) }}" class="text-xs text-gray-400 px-2 py-1 bg-gray-800 hover:bg-gray-700 rounded">View</a>
                        @can('suppliers.edit')<a href="{{ route('suppliers.edit',$supplier) }}" class="text-xs text-gray-400 px-2 py-1 bg-gray-800 hover:bg-gray-700 rounded">Edit</a>@endcan
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-4 py-12 text-center text-sm text-gray-600">No suppliers found</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t border-gray-800 flex justify-between items-center text-xs text-gray-500">
        <span>{{ $suppliers->total() }} suppliers</span>
        {{ $suppliers->withQueryString()->links() }}
    </div>
</div>
@endsection