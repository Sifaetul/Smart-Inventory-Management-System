<?php $__env->startSection('title', 'Stock Movements'); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('stock.adjust')): ?>
    <button onclick="document.getElementById('quickAdjustModal').classList.remove('hidden')"
            class="btn btn-primary btn-sm">+ Adjust Stock</button>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="table-wrap">
    <div class="px-4 py-3 border-b border-gray-800">
        <form method="GET" class="flex items-center gap-3 flex-wrap">
            <div class="flex items-center gap-2 bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 max-w-xs flex-1">
                <span class="text-gray-500 text-sm">🔍</span>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                       placeholder="Reference number…"
                       class="bg-transparent text-sm text-gray-200 placeholder-gray-500 outline-none w-full">
            </div>
            <select name="type" class="form-select w-auto text-sm py-2">
                <option value="">All Types</option>
                <?php $__currentLoopData = ['in','out','adjustment','transfer','return','damage']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($t); ?>" <?php echo e(request('type') === $t ? 'selected' : ''); ?>><?php echo e(ucfirst($t)); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <input type="date" name="from" value="<?php echo e(request('from', now()->subMonth()->toDateString())); ?>" class="form-select text-sm py-2">
            <input type="date" name="to"   value="<?php echo e(request('to',   now()->toDateString())); ?>"            class="form-select text-sm py-2">
            <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
        </form>
    </div>

    <table>
        <thead>
            <tr><th>Reference</th><th>Product</th><th>Type</th><th>Change</th><th>Before → After</th><th>User</th><th>Date</th><th>Reason</th></tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $typeClasses = ['in'=>'badge-success','out'=>'badge-danger','adjustment'=>'badge-purple','damage'=>'badge-warning','return'=>'badge-info','transfer'=>'badge-info'];
                $typeLabels  = ['in'=>'↑ IN','out'=>'↓ OUT','adjustment'=>'✱ ADJ','damage'=>'⚠ DMG','return'=>'↩ RTN','transfer'=>'↔ TRF'];
            ?>
            <tr>
                <td class="font-mono text-sky-400 text-xs"><?php echo e($tx->reference_number); ?></td>
                <td>
                    <a href="<?php echo e(route('products.show', $tx->product)); ?>" class="hover:text-sky-400"><?php echo e($tx->product->name); ?></a>
                    <div class="text-[10px] text-gray-500 font-mono"><?php echo e($tx->product->sku); ?></div>
                </td>
                <td><span class="badge <?php echo e($typeClasses[$tx->type] ?? 'badge-gray'); ?>"><?php echo e($typeLabels[$tx->type] ?? $tx->type); ?></span></td>
                <td class="font-mono text-sm <?php echo e($tx->quantity > 0 ? 'text-emerald-400' : 'text-red-400'); ?>">
                    <?php echo e($tx->quantity > 0 ? '+' : ''); ?><?php echo e($tx->quantity); ?>

                </td>
                <td class="font-mono text-xs text-gray-400"><?php echo e($tx->quantity_before); ?> → <?php echo e($tx->quantity_after); ?></td>
                <td class="text-sm"><?php echo e($tx->user->name); ?></td>
                <td class="font-mono text-xs"><?php echo e($tx->transaction_date->format('Y-m-d H:i')); ?></td>
                <td class="text-xs text-gray-400 max-w-[180px] truncate" title="<?php echo e($tx->reason); ?>"><?php echo e($tx->reason); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="8" class="text-center py-12 text-gray-500">No transactions found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="px-4 py-3 border-t border-gray-800"><?php echo e($transactions->withQueryString()->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>


<div id="quickAdjustModal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center backdrop-blur-sm">
  <div class="bg-gray-900 border border-gray-700 rounded-xl w-full max-w-md p-6">
    <h2 class="text-base font-bold mb-4">Quick Stock Adjustment</h2>
    <form method="POST" action="<?php echo e(route('stock.adjust')); ?>" class="space-y-4">
      <?php echo csrf_field(); ?>
      <div>
        <label class="form-label">Product *</label>
        <select name="product_id" required class="form-select w-full">
          <option value="">Select product…</option>
          <?php $__currentLoopData = \App\Models\Product::where('is_active',true)->orderBy('name')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($p->id); ?>"><?php echo e($p->name); ?> (<?php echo e($p->sku); ?>) — <?php echo e($p->quantity); ?> <?php echo e($p->unit); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="form-label">Type *</label>
          <select name="type" required class="form-select w-full">
            <?php $__currentLoopData = ['in'=>'Stock In','out'=>'Stock Out','adjustment'=>'Adjustment','damage'=>'Damage','return'=>'Return','transfer'=>'Transfer']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v=>$l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($v); ?>"><?php echo e($l); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
        <div>
          <label class="form-label">Quantity *</label>
          <input type="number" name="quantity" required min="1" class="form-input">
        </div>
      </div>
      <div>
        <label class="form-label">Reason *</label>
        <textarea name="reason" required rows="2" class="form-textarea"></textarea>
      </div>
      <div class="flex gap-3 justify-end pt-2">
        <button type="button" onclick="document.getElementById('quickAdjustModal').classList.add('hidden')" class="btn btn-secondary btn-sm">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm">Apply Adjustment</button>
      </div>
    </form>
  </div>
</div>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/traxem_harze/Desktop/SIFAT/Projects/TRAXEM's Inventory/resources/views/stock/index.blade.php ENDPATH**/ ?>