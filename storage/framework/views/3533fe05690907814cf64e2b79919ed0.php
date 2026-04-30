<?php $__env->startSection('title','Supplier Report'); ?>
<?php $__env->startSection('header-actions'); ?>
<a href="<?php echo e(route('reports.valuation')); ?>" class="btn btn-secondary btn-sm">Valuation</a>
<a href="<?php echo e(route('reports.movement')); ?>" class="btn btn-secondary btn-sm">Movement</a>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="table-wrap">
  <table>
    <thead><tr><th>Supplier</th><th>Status</th><th>Total Orders</th><th>Total Spend</th><th>Credit Limit</th><th>Terms</th><th>Actions</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <tr>
        <td><div class="font-medium"><?php echo e($supplier->name); ?></div><div class="text-xs text-gray-400"><?php echo e($supplier->contact_person); ?></div></td>
        <td><span class="badge <?php echo e($supplier->status==='active'?'badge-success':'badge-gray'); ?>"><?php echo e(ucfirst($supplier->status)); ?></span></td>
        <td class="font-mono"><?php echo e($supplier->purchase_orders_count); ?></td>
        <td class="font-mono font-semibold text-emerald-400">$<?php echo e(number_format($supplier->total_spend ?? 0, 0)); ?></td>
        <td class="font-mono">$<?php echo e(number_format($supplier->credit_limit, 0)); ?></td>
        <td class="text-sm text-gray-400">Net <?php echo e($supplier->payment_terms); ?>d</td>
        <td><a href="<?php echo e(route('suppliers.show',$supplier)); ?>" class="btn btn-secondary btn-sm">View</a></td>
      </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <tr><td colspan="7" class="text-center py-10 text-gray-500">No suppliers.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/traxem_harze/Desktop/SIFAT/Projects/TRAXEM's Inventory/resources/views/reports/suppliers.blade.php ENDPATH**/ ?>