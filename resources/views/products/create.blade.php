@extends('layouts.app')
@section('title','Add Product')
@section('header-actions')
<a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">← Back</a>
@endsection
@section('content')
<div class="card max-w-3xl">
    <div class="card-header"><span class="card-title">New Product</span></div>
    <form method="POST" action="{{ route('products.store') }}" class="p-6 space-y-6">
        @csrf

        @if($errors->any())
        <div class="px-4 py-3 rounded-lg text-sm" style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);color:#f87171">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
        @endif

        {{-- Basic Info --}}
        <div class="space-y-4">
            <h2 class="text-xs font-semibold uppercase tracking-wider" style="color:var(--text3)">Basic Info</h2>
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1.5 col-span-2">
                    <label class="form-label">Product Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="form-input">
                </div>
                <div class="space-y-1.5">
                    <label class="form-label">Product Code *</label>
                    <input type="text" name="sku" value="{{ old('sku') }}" required placeholder="e.g. PH-001" class="form-input font-mono">
                </div>
                <div class="space-y-1.5">
                    <label class="form-label">Barcode</label>
                    <input type="text" name="barcode" value="{{ old('barcode') }}" class="form-input font-mono">
                </div>
                <div class="space-y-1.5">
                    <label class="form-label">Category *</label>
                    <select name="category_id" required class="form-select w-full">
                        <option value="">Select category</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id')==$cat->id?'selected':'' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="form-label">Supplier</label>
                    <select name="supplier_id" class="form-select w-full">
                        <option value="">Select supplier</option>
                        @foreach($suppliers as $sup)
                        <option value="{{ $sup->id }}" {{ old('supplier_id')==$sup->id?'selected':'' }}>{{ $sup->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1.5 col-span-2">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="3" class="form-textarea">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Pricing --}}
        <div class="space-y-4">
            <h2 class="text-xs font-semibold uppercase tracking-wider" style="color:var(--text3)">Pricing</h2>
            <div class="grid grid-cols-3 gap-4">
                <div class="space-y-1.5">
                    <label class="form-label">Cost Price *</label>
                    <input type="number" name="cost_price" value="{{ old('cost_price',0) }}" step="0.01" min="0" required class="form-input font-mono">
                </div>
                <div class="space-y-1.5">
                    <label class="form-label">Selling Price *</label>
                    <input type="number" name="unit_price" value="{{ old('unit_price',0) }}" step="0.01" min="0" required class="form-input font-mono">
                </div>
                <div class="space-y-1.5">
                    <label class="form-label">Unit</label>
                    <select name="unit" class="form-select w-full">
                        @foreach(['pcs','kg','liter','pairs','sheets','boxes','rolls','meters'] as $u)
                        <option value="{{ $u }}" {{ old('unit','pcs')==$u?'selected':'' }}>{{ $u }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Stock Levels --}}
        <div class="space-y-4">
            <h2 class="text-xs font-semibold uppercase tracking-wider" style="color:var(--text3)">Stock Levels</h2>
            <div class="grid grid-cols-4 gap-4">
                @foreach([['quantity','Starting Qty',0],['min_stock_level','Low Stock At',5],['reorder_point','Reorder At',20],['max_stock_level','Max Qty',1000]] as [$n,$l,$d])
                <div class="space-y-1.5">
                    <label class="form-label">{{ $l }} *</label>
                    <input type="number" name="{{ $n }}" value="{{ old($n,$d) }}" min="0" required class="form-input font-mono">
                </div>
                @endforeach
            </div>
        </div>

        {{-- Location --}}
        <div class="space-y-4">
            <h2 class="text-xs font-semibold uppercase tracking-wider" style="color:var(--text3)">Location</h2>
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="form-label">Warehouse Location</label>
                    <input type="text" name="location" value="{{ old('location') }}" placeholder="e.g. A1-B2" class="form-input font-mono">
                </div>
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn btn-primary btn-md">Save Product</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary btn-md">Cancel</a>
        </div>
    </form>
</div>
@endsection