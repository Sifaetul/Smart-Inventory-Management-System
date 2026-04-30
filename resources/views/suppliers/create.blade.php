{{-- This is suppliers/create.blade.php --}}
@extends('layouts.app')
@section('title', isset($supplier) ? 'Edit Supplier' : 'New Supplier')
@section('topbar-actions')
  <a href="{{ route('suppliers.index') }}" class="btn btn-secondary btn-sm">← Back</a>
@endsection
@section('content')
<div class="max-w-2xl mx-auto">
  <form method="POST" action="{{ isset($supplier) ? route('suppliers.update',$supplier) : route('suppliers.store') }}">
    @csrf @if(isset($supplier)) @method('PUT') @endif
    @if($errors->any())<div class="mb-4 p-4 bg-red-900/30 border border-red-700/50 rounded-xl text-sm text-red-400"><ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{$e}}</li>@endforeach</ul></div>@endif
    <div class="card mb-4">
      <div class="card-header"><span class="card-title">🤝 Supplier Information</span></div>
      <div class="card-body grid grid-cols-2 gap-4">
        <div class="form-group"><label class="form-label">Company Name *</label><input type="text" name="name" value="{{ old('name',$supplier->name??'') }}" class="form-input" required></div>
        <div class="form-group"><label class="form-label">Supplier Code *</label><input type="text" name="code" value="{{ old('code',$supplier->code??'') }}" class="form-input font-mono" required></div>
        <div class="form-group"><label class="form-label">Contact Person</label><input type="text" name="contact_person" value="{{ old('contact_person',$supplier->contact_person??'') }}" class="form-input"></div>
        <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email',$supplier->email??'') }}" class="form-input"></div>
        <div class="form-group"><label class="form-label">Phone</label><input type="text" name="phone" value="{{ old('phone',$supplier->phone??'') }}" class="form-input"></div>
        <div class="form-group"><label class="form-label">Country</label><input type="text" name="country" value="{{ old('country',$supplier->country??'') }}" class="form-input"></div>
        <div class="form-group"><label class="form-label">City</label><input type="text" name="city" value="{{ old('city',$supplier->city??'') }}" class="form-input"></div>
        <div class="form-group"><label class="form-label">Status</label>
          <select name="status" class="form-select">
            <option value="active"      {{ old('status',$supplier->status??'active')==='active'?'selected':'' }}>Active</option>
            <option value="inactive"    {{ old('status',$supplier->status??'')==='inactive'?'selected':'' }}>Inactive</option>
            <option value="blacklisted" {{ old('status',$supplier->status??'')==='blacklisted'?'selected':'' }}>Blacklisted</option>
          </select>
        </div>
        <div class="form-group"><label class="form-label">Credit Limit ($)</label><input type="number" step="0.01" name="credit_limit" value="{{ old('credit_limit',$supplier->credit_limit??0) }}" class="form-input font-mono"></div>
        <div class="form-group"><label class="form-label">Payment Terms (days)</label><input type="number" name="payment_terms" value="{{ old('payment_terms',$supplier->payment_terms??30) }}" class="form-input font-mono"></div>
        <div class="form-group col-span-2"><label class="form-label">Address</label><textarea name="address" class="form-textarea" rows="2">{{ old('address',$supplier->address??'') }}</textarea></div>
        <div class="form-group col-span-2"><label class="form-label">Notes</label><textarea name="notes" class="form-textarea" rows="2">{{ old('notes',$supplier->notes??'') }}</textarea></div>
      </div>
    </div>
    <div class="flex gap-3 justify-end">
      <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Cancel</a>
      <button type="submit" class="btn btn-primary">{{ isset($supplier) ? '✓ Update Supplier' : '+ Add Supplier' }}</button>
    </div>
  </form>
</div>
@endsection
