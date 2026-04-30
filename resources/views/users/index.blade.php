@extends('layouts.app')
@section('title','Users & Roles')
@section('topbar-actions')
  <button onclick="document.getElementById('addUserModal').classList.remove('hidden')" class="btn btn-primary btn-sm">+ Invite User</button>
@endsection
@section('content')
<div class="table-wrap mb-6">
  <table>
    <thead><tr><th>User</th><th>Email</th><th>Role</th><th>Actions</th></tr></thead>
    <tbody>
      @forelse($users as $user)
      <tr>
        <td><div class="flex items-center gap-3">
          <div class="w-8 h-8 rounded-full bg-gradient-to-br from-violet-600 to-sky-500 flex items-center justify-center text-xs font-bold">{{ strtoupper(substr($user->name,0,2)) }}</div>
          <span class="font-medium">{{ $user->name }}</span>
          @if($user->id === auth()->id())<span class="badge badge-gray text-[10px] ml-1">You</span>@endif
        </div></td>
        <td class="text-gray-400 text-sm">{{ $user->email }}</td>
        <td>
          @foreach($user->roles as $role)
          <span class="badge {{ $role->name==='admin'?'badge-purple':($role->name==='manager'?'badge-info':'badge-success') }}">{{ ucfirst($role->name) }}</span>
          @endforeach
        </td>
        <td><div class="flex gap-2">
          <button onclick="editUser({{ $user->id }},'{{ $user->name }}','{{ $user->email }}','{{ $user->roles->first()?->name }}')" class="btn btn-secondary btn-sm">Edit</button>
          @if($user->id !== auth()->id())
          <form method="POST" action="{{ route('users.destroy',$user) }}">@csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete {{ $user->name }}?')">Delete</button>
          </form>
          @endif
        </div></td>
      </tr>
      @empty<tr><td colspan="4" class="text-center py-10 text-gray-500">No users found.</td></tr>
      @endforelse
    </tbody>
  </table>
  <div class="px-4 py-3 border-t border-gray-800">{{ $users->links() }}</div>
</div>

{{-- Roles Matrix --}}
<div class="card">
  <div class="card-header"><span class="card-title">🔐 Permissions Matrix</span></div>
  <div class="card-body overflow-x-auto">
    <table>
      <thead><tr><th>Permission</th><th>Admin</th><th>Manager</th><th>Staff</th></tr></thead>
      <tbody>
        @foreach([['View Products','✅','✅','✅'],['Create / Edit Products','✅','✅','❌'],['Delete Products','✅','❌','❌'],['Adjust Stock','✅','✅','✅'],['Approve Orders','✅','✅','❌'],['Receive Stock','✅','✅','✅'],['View Reports','✅','✅','❌'],['Export Reports','✅','✅','❌'],['Manage Users','✅','❌','❌'],['Resolve Alerts','✅','✅','❌']] as [$perm,$a,$m,$s])
        <tr><td>{{ $perm }}</td><td class="text-center text-base">{{ $a }}</td><td class="text-center text-base">{{ $m }}</td><td class="text-center text-base">{{ $s }}</td></tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

{{-- Add User Modal --}}
<div id="addUserModal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center backdrop-blur-sm">
  <div class="bg-gray-900 border border-gray-700 rounded-xl w-full max-w-md p-6">
    <h2 class="text-base font-bold mb-4">New User</h2>
    <form method="POST" action="{{ route('users.store') }}" class="space-y-3">
      @csrf
      <div><label class="form-label">Full Name *</label><input type="text" name="name" class="form-input" required></div>
      <div><label class="form-label">Email *</label><input type="email" name="email" class="form-input" required></div>
      <div><label class="form-label">Password *</label><input type="password" name="password" class="form-input" required></div>
      <div><label class="form-label">Confirm Password *</label><input type="password" name="password_confirmation" class="form-input" required></div>
      <div><label class="form-label">Role *</label>
        <select name="role" class="form-select">
          @foreach($roles as $role)<option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>@endforeach
        </select>
      </div>
      <div class="flex gap-3 justify-end pt-2">
        <button type="button" onclick="document.getElementById('addUserModal').classList.add('hidden')" class="btn btn-secondary">Cancel</button>
        <button type="submit" class="btn btn-primary">Create User</button>
      </div>
    </form>
  </div>
</div>

{{-- Edit User Modal --}}
<div id="editUserModal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center backdrop-blur-sm">
  <div class="bg-gray-900 border border-gray-700 rounded-xl w-full max-w-md p-6">
    <h2 class="text-base font-bold mb-4">Edit User</h2>
    <form method="POST" id="editUserForm" class="space-y-3">
      @csrf @method('PUT')
      <div><label class="form-label">Full Name *</label><input type="text" name="name" id="editUserName" class="form-input" required></div>
      <div><label class="form-label">Email *</label><input type="email" name="email" id="editUserEmail" class="form-input" required></div>
      <div><label class="form-label">New Password <span class="text-gray-500">(leave blank to keep)</span></label><input type="password" name="password" class="form-input"></div>
      <div><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-input"></div>
      <div><label class="form-label">Role *</label>
        <select name="role" id="editUserRole" class="form-select">
          @foreach($roles as $role)<option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>@endforeach
        </select>
      </div>
      <div class="flex gap-3 justify-end pt-2">
        <button type="button" onclick="document.getElementById('editUserModal').classList.add('hidden')" class="btn btn-secondary">Cancel</button>
        <button type="submit" class="btn btn-primary">Update User</button>
      </div>
    </form>
  </div>
</div>
@endsection
@push('scripts')
<script>
function editUser(id, name, email, role) {
  document.getElementById('editUserForm').action = '/users/' + id;
  document.getElementById('editUserName').value  = name;
  document.getElementById('editUserEmail').value = email;
  document.getElementById('editUserRole').value  = role;
  document.getElementById('editUserModal').classList.remove('hidden');
}
</script>
@endpush
