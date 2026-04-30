<?php $__env->startSection('title', 'Stock Alerts'); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <form method="POST" action="<?php echo e(route('alerts.read-all')); ?>">
        <?php echo csrf_field(); ?>
        <button type="submit" class="btn btn-secondary btn-sm">✓ Mark All Resolved</button>
    </form>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="stat-card border-t-2 border-t-red-500">
        <div class="text-xs text-gray-500 uppercase tracking-wider mb-2">Critical</div>
        <div class="text-3xl font-bold font-mono text-red-400"><?php echo e($alerts->where('severity','critical')->count()); ?></div>
    </div>
    <div class="stat-card border-t-2 border-t-amber-500">
        <div class="text-xs text-gray-500 uppercase tracking-wider mb-2">Warnings</div>
        <div class="text-3xl font-bold font-mono text-amber-400"><?php echo e($alerts->where('severity','warning')->count()); ?></div>
    </div>
    <div class="stat-card border-t-2 border-t-sky-500">
        <div class="text-xs text-gray-500 uppercase tracking-wider mb-2">Info</div>
        <div class="text-3xl font-bold font-mono text-sky-400"><?php echo e($alerts->where('severity','info')->count()); ?></div>
    </div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">🔔 Unresolved Alerts (<?php echo e($alerts->count()); ?>)</span></div>
    <div class="divide-y divide-gray-800">
        <?php $__empty_1 = true; $__currentLoopData = $alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="flex items-start gap-4 px-5 py-4 hover:bg-gray-800/30">
            <div class="mt-1 w-2.5 h-2.5 rounded-full flex-shrink-0
                <?php echo e($alert->severity === 'critical' ? 'bg-red-400 shadow-[0_0_6px_#f87171]' : ($alert->severity === 'warning' ? 'bg-amber-400' : 'bg-sky-400')); ?>">
            </div>
            <div class="flex-1">
                <div class="text-sm text-gray-200"><?php echo e($alert->message); ?></div>
                <div class="flex items-center gap-3 mt-1">
                    <span class="badge <?php echo e($alert->severity === 'critical' ? 'badge-danger' : ($alert->severity === 'warning' ? 'badge-warning' : 'badge-info')); ?> text-[10px]">
                        <?php echo e(ucfirst($alert->severity)); ?>

                    </span>
                    <span class="text-[11px] text-gray-500 font-mono"><?php echo e($alert->created_at->diffForHumans()); ?></span>
                    <?php if($alert->product): ?>
                    <a href="<?php echo e(route('products.show', $alert->product)); ?>"
                       class="text-[11px] text-sky-400 hover:text-sky-300">View product →</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="flex gap-2">
                <?php if($alert->type === 'low_stock' || $alert->type === 'out_of_stock'): ?>
                <a href="<?php echo e(route('orders.create')); ?>" class="btn btn-primary btn-sm">🛒 Order</a>
                <?php endif; ?>
                <form method="POST" action="<?php echo e(route('alerts.resolve', $alert)); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-secondary btn-sm">✓ Resolve</button>
                </form>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="px-5 py-12 text-center text-gray-500">
            <div class="text-4xl mb-3">✓</div>
            <div class="text-sm">No unresolved alerts — warehouse is in good shape!</div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/traxem_harze/Desktop/SIFAT/Projects/TRAXEM's Inventory/resources/views/alerts/index.blade.php ENDPATH**/ ?>