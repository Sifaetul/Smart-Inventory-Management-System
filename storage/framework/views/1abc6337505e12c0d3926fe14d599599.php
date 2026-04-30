<?php $__env->startSection('title','Stock Movement Report'); ?>
<?php $__env->startSection('header-actions'); ?>
<a href="<?php echo e(route('reports.valuation')); ?>" class="btn btn-secondary btn-sm">Valuation</a>
<a href="<?php echo e(route('reports.suppliers')); ?>" class="btn btn-secondary btn-sm">Suppliers</a>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="card mb-6">
  <div class="card-header"><span class="card-title">Filter</span></div>
  <form method="GET" class="flex items-center gap-3 p-4">
    <div>
      <label class="form-label">From</label>
      <input type="date" name="from" value="<?php echo e($from); ?>" class="form-input w-40">
    </div>
    <div>
      <label class="form-label">To</label>
      <input type="date" name="to" value="<?php echo e($to); ?>" class="form-input w-40">
    </div>
    <div>
      <label class="form-label">Type</label>
      <select name="type" class="form-select">
        <option value="">All Types</option>
        <?php $__currentLoopData = ['in','out','adjustment','transfer','return','damage']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($t); ?>" <?php echo e(request('type')===$t?'selected':''); ?>><?php echo e(ucfirst($t)); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>
    <div class="pt-5"><button type="submit" class="btn btn-primary btn-sm">Filter</button></div>
  </form>
</div>

<?php if($summary->count()): ?>
<div class="grid grid-cols-3 gap-4 mb-6">
  <?php $__currentLoopData = $summary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <?php $cls=['in'=>'text-emerald-400','out'=>'text-red-400','adjustment'=>'text-purple-400','damage'=>'text-yellow-400','return'=>'text-sky-400','transfer'=>'text-cyan-400'][$type]??'text-gray-400'; ?>
  <div class="stat-card">
    <div class="form-label mb-1"><?php echo e(ucfirst($type)); ?></div>
    <div class="text-2xl font-bold font-mono <?php echo e($cls); ?>"><?php echo e(number_format($row->total_qty)); ?></div>
    <div class="text-xs text-gray-500"><?php echo e($row->count); ?> transactions</div>
  </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php endif; ?>

<div class="table-wrap">
  <table>
    <thead><tr><th>Reference</th><th>Product</th><th>Type</th><th>Change</th><th>Before → After</th><th>User</th><th>Date</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $movements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <?php $typeClasses=['in'=>'badge-success','out'=>'badge-danger','adjustment'=>'badge-purple','damage'=>'badge-warning','return'=>'badge-info','transfer'=>'badge-info'];$typeLabels=['in'=>'↑ IN','out'=>'↓ OUT','adjustment'=>'✱ ADJ','damage'=>'⚠ DMG','return'=>'↩ RTN','transfer'=>'↔ TRF']; ?>
      <tr>
        <td class="font-mono text-sky-400 text-xs"><?php echo e($tx->reference_number); ?></td>
        <td><a href="<?php echo e(route('products.show',$tx->product)); ?>" class="hover:text-sky-400"><?php echo e($tx->product->name); ?></a><div class="text-xs text-gray-500 font-mono"><?php echo e($tx->product->sku); ?></div></td>
        <td><span class="badge <?php echo e($typeClasses[$tx->type]??'badge-gray'); ?>"><?php echo e($typeLabels[$tx->type]??$tx->type); ?></span></td>
        <td class="font-mono <?php echo e($tx->quantity>0?'text-emerald-400':'text-red-400'); ?>"><?php echo e($tx->quantity>0?'+':''); ?><?php echo e($tx->quantity); ?></td>
        <td class="font-mono text-xs text-gray-400"><?php echo e($tx->quantity_before); ?> → <?php echo e($tx->quantity_after); ?></td>
        <td class="text-sm"><?php echo e($tx->user->name); ?></td>
        <td class="font-mono text-xs"><?php echo e($tx->transaction_date->format('Y-m-d H:i')); ?></td>
      </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <tr><td colspan="7" class="text-center py-10 text-gray-500">No transactions in this period.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
  <div class="px-4 py-3 border-t border-gray-800"><?php echo e($movements->withQueryString()->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/traxem_harze/Desktop/SIFAT/Projects/TRAXEM's Inventory/resources/views/reports/movement.blade.php ENDPATH**/ ?>