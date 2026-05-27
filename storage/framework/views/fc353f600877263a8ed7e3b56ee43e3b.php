<?php $__env->startSection('title', isset($supplier) ? 'Edit Supplier' : 'New Supplier'); ?>
<?php $__env->startSection('topbar-actions'); ?>
  <a href="<?php echo e(route('suppliers.index')); ?>" class="btn btn-secondary btn-sm">← Back</a>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="max-w-2xl mx-auto">
  <form method="POST" action="<?php echo e(isset($supplier) ? route('suppliers.update',$supplier) : route('suppliers.store')); ?>">
    <?php echo csrf_field(); ?> <?php if(isset($supplier)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
    <?php if($errors->any()): ?><div class="mb-4 p-4 bg-red-900/30 border border-red-700/50 rounded-xl text-sm text-red-400"><ul class="list-disc list-inside"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>
    <div class="card mb-4">
      <div class="card-header"><span class="card-title">🤝 Supplier Information</span></div>
      <div class="card-body grid grid-cols-2 gap-4">
        <div class="form-group"><label class="form-label">Company Name *</label><input type="text" name="name" value="<?php echo e(old('name',$supplier->name??'')); ?>" class="form-input" required></div>
        <div class="form-group"><label class="form-label">Supplier Code *</label><input type="text" name="code" value="<?php echo e(old('code',$supplier->code??'')); ?>" class="form-input font-mono" required></div>
        <div class="form-group"><label class="form-label">Contact Person</label><input type="text" name="contact_person" value="<?php echo e(old('contact_person',$supplier->contact_person??'')); ?>" class="form-input"></div>
        <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" value="<?php echo e(old('email',$supplier->email??'')); ?>" class="form-input"></div>
        <div class="form-group"><label class="form-label">Phone</label><input type="text" name="phone" value="<?php echo e(old('phone',$supplier->phone??'')); ?>" class="form-input"></div>
        <div class="form-group"><label class="form-label">Country</label><input type="text" name="country" value="<?php echo e(old('country',$supplier->country??'')); ?>" class="form-input"></div>
        <div class="form-group"><label class="form-label">City</label><input type="text" name="city" value="<?php echo e(old('city',$supplier->city??'')); ?>" class="form-input"></div>
        <div class="form-group"><label class="form-label">Status</label>
          <select name="status" class="form-select">
            <option value="active"      <?php echo e(old('status',$supplier->status??'active')==='active'?'selected':''); ?>>Active</option>
            <option value="inactive"    <?php echo e(old('status',$supplier->status??'')==='inactive'?'selected':''); ?>>Inactive</option>
            <option value="blacklisted" <?php echo e(old('status',$supplier->status??'')==='blacklisted'?'selected':''); ?>>Blacklisted</option>
          </select>
        </div>
        <div class="form-group"><label class="form-label">Credit Limit ($)</label><input type="number" step="0.01" name="credit_limit" value="<?php echo e(old('credit_limit',$supplier->credit_limit??0)); ?>" class="form-input font-mono"></div>
        <div class="form-group"><label class="form-label">Payment Terms (days)</label><input type="number" name="payment_terms" value="<?php echo e(old('payment_terms',$supplier->payment_terms??30)); ?>" class="form-input font-mono"></div>
        <div class="form-group col-span-2"><label class="form-label">Address</label><textarea name="address" class="form-textarea" rows="2"><?php echo e(old('address',$supplier->address??'')); ?></textarea></div>
        <div class="form-group col-span-2"><label class="form-label">Notes</label><textarea name="notes" class="form-textarea" rows="2"><?php echo e(old('notes',$supplier->notes??'')); ?></textarea></div>
      </div>
    </div>
    <div class="flex gap-3 justify-end">
      <a href="<?php echo e(route('suppliers.index')); ?>" class="btn btn-secondary">Cancel</a>
      <button type="submit" class="btn btn-primary"><?php echo e(isset($supplier) ? '✓ Update Supplier' : '+ Add Supplier'); ?></button>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/traxem_harze/Desktop/TRAXEM's Inventory copy/resources/views/suppliers/create.blade.php ENDPATH**/ ?>