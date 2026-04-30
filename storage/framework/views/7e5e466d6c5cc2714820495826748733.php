<?php $__env->startSection('title','Categories'); ?>
<?php $__env->startSection('topbar-actions'); ?>
  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('categories.create')): ?>
  <button onclick="document.getElementById('addCatModal').classList.remove('hidden')" class="btn btn-primary btn-sm">+ New Category</button>
  <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="table-wrap">
  <table>
    <thead><tr><th>Category</th><th>Slug</th><th>Products</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <tr>
        <td><div class="flex items-center gap-3"><div class="w-3 h-3 rounded" style="background:<?php echo e($cat->color ?? '#6b7280'); ?>"></div><span class="font-medium"><?php echo e($cat->name); ?></span></div></td>
        <td class="font-mono text-xs text-gray-400"><?php echo e($cat->slug); ?></td>
        <td class="font-mono"><?php echo e($cat->products_count); ?></td>
        <td><span class="badge <?php echo e($cat->is_active ? 'badge-success' : 'badge-gray'); ?>"><?php echo e($cat->is_active ? '● Active' : '○ Inactive'); ?></span></td>
        <td>
          <div class="flex gap-2">
            <button onclick="editCategory(<?php echo e($cat->id); ?>,'<?php echo e($cat->name); ?>','<?php echo e($cat->color); ?>','<?php echo e($cat->description); ?>')" class="btn btn-secondary btn-sm">Edit</button>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('categories.delete')): ?>
            <?php if($cat->products_count == 0): ?>
            <form method="POST" action="<?php echo e(route('categories.destroy',$cat)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
              <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this category?')">Delete</button>
            </form>
            <?php endif; ?>
            <?php endif; ?>
          </div>
        </td>
      </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <tr><td colspan="5" class="text-center py-10 text-gray-500">No categories yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
  <div class="px-4 py-3 border-t border-gray-800"><?php echo e($categories->links()); ?></div>
</div>


<div id="addCatModal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center backdrop-blur-sm">
  <div class="bg-gray-900 border border-gray-700 rounded-xl w-full max-w-md p-6">
    <h2 class="text-base font-bold mb-4">New Category</h2>
    <form method="POST" action="<?php echo e(route('categories.store')); ?>" class="space-y-3">
      <?php echo csrf_field(); ?>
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


<div id="editCatModal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center backdrop-blur-sm">
  <div class="bg-gray-900 border border-gray-700 rounded-xl w-full max-w-md p-6">
    <h2 class="text-base font-bold mb-4">Edit Category</h2>
    <form method="POST" id="editCatForm" class="space-y-3">
      <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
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
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
function editCategory(id, name, color, desc) {
  document.getElementById('editCatForm').action = '/categories/' + id;
  document.getElementById('editName').value  = name;
  document.getElementById('editColor').value = color || '#6b7280';
  document.getElementById('editDesc').value  = desc || '';
  document.getElementById('editCatModal').classList.remove('hidden');
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/traxem_harze/Desktop/SIFAT/Projects/TRAXEM's Inventory/resources/views/categories/index.blade.php ENDPATH**/ ?>