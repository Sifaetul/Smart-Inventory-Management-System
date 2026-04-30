<?php $__env->startSection('title','Users & Roles'); ?>
<?php $__env->startSection('topbar-actions'); ?>
  <button onclick="document.getElementById('addUserModal').classList.remove('hidden')" class="btn btn-primary btn-sm">+ Invite User</button>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="table-wrap mb-6">
  <table>
    <thead><tr><th>User</th><th>Email</th><th>Role</th><th>Actions</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <tr>
        <td><div class="flex items-center gap-3">
          <div class="w-8 h-8 rounded-full bg-gradient-to-br from-violet-600 to-sky-500 flex items-center justify-center text-xs font-bold"><?php echo e(strtoupper(substr($user->name,0,2))); ?></div>
          <span class="font-medium"><?php echo e($user->name); ?></span>
          <?php if($user->id === auth()->id()): ?><span class="badge badge-gray text-[10px] ml-1">You</span><?php endif; ?>
        </div></td>
        <td class="text-gray-400 text-sm"><?php echo e($user->email); ?></td>
        <td>
          <?php $__currentLoopData = $user->roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <span class="badge <?php echo e($role->name==='admin'?'badge-purple':($role->name==='manager'?'badge-info':'badge-success')); ?>"><?php echo e(ucfirst($role->name)); ?></span>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </td>
        <td><div class="flex gap-2">
          <button onclick="editUser(<?php echo e($user->id); ?>,'<?php echo e($user->name); ?>','<?php echo e($user->email); ?>','<?php echo e($user->roles->first()?->name); ?>')" class="btn btn-secondary btn-sm">Edit</button>
          <?php if($user->id !== auth()->id()): ?>
          <form method="POST" action="<?php echo e(route('users.destroy',$user)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete <?php echo e($user->name); ?>?')">Delete</button>
          </form>
          <?php endif; ?>
        </div></td>
      </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="4" class="text-center py-10 text-gray-500">No users found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
  <div class="px-4 py-3 border-t border-gray-800"><?php echo e($users->links()); ?></div>
</div>


<div class="card">
  <div class="card-header"><span class="card-title">🔐 Permissions Matrix</span></div>
  <div class="card-body overflow-x-auto">
    <table>
      <thead><tr><th>Permission</th><th>Admin</th><th>Manager</th><th>Staff</th></tr></thead>
      <tbody>
        <?php $__currentLoopData = [['View Products','✅','✅','✅'],['Create / Edit Products','✅','✅','❌'],['Delete Products','✅','❌','❌'],['Adjust Stock','✅','✅','✅'],['Approve Orders','✅','✅','❌'],['Receive Stock','✅','✅','✅'],['View Reports','✅','✅','❌'],['Export Reports','✅','✅','❌'],['Manage Users','✅','❌','❌'],['Resolve Alerts','✅','✅','❌']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$perm,$a,$m,$s]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr><td><?php echo e($perm); ?></td><td class="text-center text-base"><?php echo e($a); ?></td><td class="text-center text-base"><?php echo e($m); ?></td><td class="text-center text-base"><?php echo e($s); ?></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tbody>
    </table>
  </div>
</div>


<div id="addUserModal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center backdrop-blur-sm">
  <div class="bg-gray-900 border border-gray-700 rounded-xl w-full max-w-md p-6">
    <h2 class="text-base font-bold mb-4">New User</h2>
    <form method="POST" action="<?php echo e(route('users.store')); ?>" class="space-y-3">
      <?php echo csrf_field(); ?>
      <div><label class="form-label">Full Name *</label><input type="text" name="name" class="form-input" required></div>
      <div><label class="form-label">Email *</label><input type="email" name="email" class="form-input" required></div>
      <div><label class="form-label">Password *</label><input type="password" name="password" class="form-input" required></div>
      <div><label class="form-label">Confirm Password *</label><input type="password" name="password_confirmation" class="form-input" required></div>
      <div><label class="form-label">Role *</label>
        <select name="role" class="form-select">
          <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($role->name); ?>"><?php echo e(ucfirst($role->name)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
      <div class="flex gap-3 justify-end pt-2">
        <button type="button" onclick="document.getElementById('addUserModal').classList.add('hidden')" class="btn btn-secondary">Cancel</button>
        <button type="submit" class="btn btn-primary">Create User</button>
      </div>
    </form>
  </div>
</div>


<div id="editUserModal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center backdrop-blur-sm">
  <div class="bg-gray-900 border border-gray-700 rounded-xl w-full max-w-md p-6">
    <h2 class="text-base font-bold mb-4">Edit User</h2>
    <form method="POST" id="editUserForm" class="space-y-3">
      <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
      <div><label class="form-label">Full Name *</label><input type="text" name="name" id="editUserName" class="form-input" required></div>
      <div><label class="form-label">Email *</label><input type="email" name="email" id="editUserEmail" class="form-input" required></div>
      <div><label class="form-label">New Password <span class="text-gray-500">(leave blank to keep)</span></label><input type="password" name="password" class="form-input"></div>
      <div><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-input"></div>
      <div><label class="form-label">Role *</label>
        <select name="role" id="editUserRole" class="form-select">
          <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($role->name); ?>"><?php echo e(ucfirst($role->name)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
      <div class="flex gap-3 justify-end pt-2">
        <button type="button" onclick="document.getElementById('editUserModal').classList.add('hidden')" class="btn btn-secondary">Cancel</button>
        <button type="submit" class="btn btn-primary">Update User</button>
      </div>
    </form>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
function editUser(id, name, email, role) {
  document.getElementById('editUserForm').action = '/users/' + id;
  document.getElementById('editUserName').value  = name;
  document.getElementById('editUserEmail').value = email;
  document.getElementById('editUserRole').value  = role;
  document.getElementById('editUserModal').classList.remove('hidden');
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/traxem_harze/Desktop/SIFAT/Projects/TRAXEM's Inventory/resources/views/users/index.blade.php ENDPATH**/ ?>