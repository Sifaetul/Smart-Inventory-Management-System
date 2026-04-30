@extends('layouts.app')
@section('title', isset($product) ? 'Edit Product' : 'Add Product')

@section('topbar-actions')
    <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">← Back to Products</a>
@endsection

@section('content')
<div class="max-w-3xl mx-auto">
    <form method="POST"
          action="{{ isset($product) ? route('products.update', $product) : route('products.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if(isset($product)) @method('PUT') @endif

        @if($errors->any())
        <div class="mb-5 p-4 rounded-xl text-sm" style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);color:#f87171">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
        @endif

        {{-- Basic Info --}}
        <div class="card mb-5">
            <div class="card-header"><span class="card-title">📦 Basic Information</span></div>
            <div class="p-5 grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="form-label">Product Name *</label>
                    <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}"
                           class="form-input" placeholder="e.g. Hydraulic Pump 200L" required>
                </div>
                <div>
                    <label class="form-label">Product Code *</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}"
                           class="form-input font-mono" placeholder="e.g. HYD-001" required>
                </div>
                <div>
                    <label class="form-label">Barcode</label>
                    <input type="text" name="barcode" value="{{ old('barcode', $product->barcode ?? '') }}"
                           class="form-input font-mono" placeholder="Scan or enter">
                </div>
                <div>
                    <label class="form-label">Category *</label>
                    <select name="category_id" class="form-select w-full" required>
                        <option value="">Select category…</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Unit *</label>
                    <select name="unit" class="form-select w-full">
                        @foreach(['pcs','kg','liter','pairs','sheets','boxes','rolls','meters'] as $u)
                        <option value="{{ $u }}" {{ old('unit', $product->unit ?? 'pcs') === $u ? 'selected' : '' }}>{{ $u }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-textarea" rows="3"
                              placeholder="Product description…">{{ old('description', $product->description ?? '') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Pricing --}}
        <div class="card mb-5">
            <div class="card-header"><span class="card-title">💰 Pricing</span></div>
            <div class="p-5 grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Selling Price ($) *</label>
                    <input type="number" step="0.01" min="0" name="unit_price"
                           value="{{ old('unit_price', $product->unit_price ?? '') }}"
                           class="form-input font-mono" required>
                </div>
                <div>
                    <label class="form-label">Cost Price ($) *</label>
                    <input type="number" step="0.01" min="0" name="cost_price"
                           value="{{ old('cost_price', $product->cost_price ?? '') }}"
                           class="form-input font-mono" required>
                </div>
            </div>
        </div>

        {{-- Stock Levels --}}
        <div class="card mb-5">
            <div class="card-header"><span class="card-title">📊 Stock Configuration</span></div>
            <div class="p-5 grid grid-cols-2 gap-4">
                @if(!isset($product))
                <div>
                    <label class="form-label">Starting Qty *</label>
                    <input type="number" min="0" name="quantity"
                           value="{{ old('quantity', 0) }}"
                           class="form-input font-mono" required>
                </div>
                @endif
                <div>
                    <label class="form-label">Low Stock At *</label>
                    <input type="number" min="0" name="min_stock_level"
                           value="{{ old('min_stock_level', $product->min_stock_level ?? 5) }}"
                           class="form-input font-mono" required>
                </div>
                <div>
                    <label class="form-label">Max Qty *</label>
                    <input type="number" min="1" name="max_stock_level"
                           value="{{ old('max_stock_level', $product->max_stock_level ?? 1000) }}"
                           class="form-input font-mono" required>
                </div>
                <div>
                    <label class="form-label">Reorder At *</label>
                    <input type="number" min="0" name="reorder_point"
                           value="{{ old('reorder_point', $product->reorder_point ?? 20) }}"
                           class="form-input font-mono" required>
                </div>
                <div>
                    <label class="form-label">Warehouse Location</label>
                    <input type="text" name="location"
                           value="{{ old('location', $product->location ?? '') }}"
                           class="form-input font-mono" placeholder="e.g. A-01-01">
                    <p class="text-xs mt-1" style="color:var(--text3)">Format: Zone-Row-Bin</p>
                </div>
                <div>
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-select w-full">
                        <option value="active"       {{ old('status', $product->status ?? 'active') === 'active'       ? 'selected' : '' }}>Active</option>
                        <option value="inactive"     {{ old('status', $product->status ?? '')       === 'inactive'     ? 'selected' : '' }}>Inactive</option>
                        <option value="discontinued" {{ old('status', $product->status ?? '')       === 'discontinued' ? 'selected' : '' }}>Discontinued</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="flex gap-3 justify-end">
            <a href="{{ route('products.index') }}" class="btn btn-secondary btn-md">Cancel</a>
            <button type="submit" class="btn btn-primary btn-md">
                {{ isset($product) ? '✓ Update Product' : '+ Create Product' }}
            </button>
        </div>
    </form>
</div>
@endsection