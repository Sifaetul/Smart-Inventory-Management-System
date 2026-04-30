@extends('layouts.app')
@section('title','Categories')
@section('topbar-actions')
  @can('categories.create')
  <button onclick="document.getElementById('addCatModal').classList.remove('hidden')" class="btn btn-primary btn-sm">+ New Category</button>
  @endcan
@endsection
@section('content')
<div class="table-wrap">
  <table>
    <thead><tr><th>Category</th><th>Slug</th><th>Products</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      @forelse($categories as $cat)
      <tr>
        <td><div class="flex items-center gap-3"><div class="w-3 h-3 rounded" style="background:{{ $cat->color ?? '#6b7280' }}"></div><span class="font-medium">{{ $cat->name }}</span></div></td>
        <td class="font-mono text-xs text-gray-400">{{ $cat->slug }}</td>
        <td class="font-mono">{{ $cat->products_count }}</td>
        <td><span class="badge {{ $cat->is_active ? 'badge-success' : 'badge-gray' }}">{{ $cat->is_active ? '● Active' : '○ Inactive' }}</span></td>
        <td>
          <div class="flex gap-2">
            <button onclick="editCategory({{ $cat->id }},'{{ $cat->name }}','{{ $cat->color }}','{{ $cat->description }}')" class="btn btn-secondary btn-sm">Edit</button>
            @can('categories.delete')
            @if($cat->products_count == 0)
            <form method="POST" action="{{ route('categories.destroy',$cat) }}">@csrf @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this category?')">Delete</button>
            </form>
            @endif
            @endcan
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="5" class="text-center py-10 text-gray-500">No categories yet.</td></tr>
      @endforelse
    </tbody>
  </table>
  <div class="px-4 py-3 border-t border-gray-800">{{ $categories->links() }}</div>
</div>

{{-- Add Modal --}}
<div id="addCatModal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center backdrop-blur-sm">
  <div class="bg-gray-900 border border-gray-700 rounded-xl w-full max-w-md p-6">
    <h2 class="text-base font-bold mb-4">New Category</h2>
    <form method="POST" action="{{ route('categories.store') }}" class="space-y-3">
      @csrf
      <div><label class="form-label">Name *</label><input type="text" name="name" class="form-input" required></div>
      <div><label class="form-label">Color</label><input type="color" name="color" value="#6366f1" class="form-input h-10 p-1"></div>
      <div><label class="form-label">Description</label><textarea name="description" class="form-textarea" rows="2"></textarea></div>
      <div class="flex gap-3 justify-end pt-2">
        <button type="button" onclick="document.getElementById('addCatModal').classList.add('hidden')" class="btn btn-secondary">Cancel</button>
        <button type="submit" class="btn btn-primary">Create</button>
      </div>
    </form>
  </div>
</div>

{{-- Edit Modal --}}
<div id="editCatModal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center backdrop-blur-sm">
  <div class="bg-gray-900 border border-gray-700 rounded-xl w-full max-w-md p-6">
    <h2 class="text-base font-bold mb-4">Edit Category</h2>
    <form method="POST" id="editCatForm" class="space-y-3">
      @csrf @method('PUT')
      <div><label class="form-label">Name *</label><input type="text" name="name" id="editName" class="form-input" required></div>
      <div><label class="form-label">Color</label><input type="color" name="color" id="editColor" class="form-input h-10 p-1"></div>
      <div><label class="form-label">Description</label><textarea name="description" id="editDesc" class="form-textarea" rows="2"></textarea></div>
      <div class="flex gap-3 justify-end pt-2">
        <button type="button" onclick="document.getElementById('editCatModal').classList.add('hidden')" class="btn btn-secondary">Cancel</button>
        <button type="submit" class="btn btn-primary">Update</button>
      </div>
    </form>
  </div>
</div>
@endsection
@push('scripts')
<script>
function editCategory(id, name, color, desc) {
  document.getElementById('editCatForm').action = '/categories/' + id;
  document.getElementById('editName').value  = name;
  document.getElementById('editColor').value = color || '#6b7280';
  document.getElementById('editDesc').value  = desc || '';
  document.getElementById('editCatModal').classList.remove('hidden');
}
</script>
@endpush
