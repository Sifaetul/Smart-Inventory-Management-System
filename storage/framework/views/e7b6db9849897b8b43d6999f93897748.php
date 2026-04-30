<?php $__env->startSection('title','Suppliers'); ?>
<?php $__env->startSection('header-actions'); ?>
<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('suppliers.create')): ?>
<a href="<?php echo e(route('suppliers.create')); ?>" class="inline-flex items-center gap-1.5 bg-cyan-400 hover:bg-cyan-300 text-black text-xs font-semibold px-3 py-2 rounded-lg">+ Add Supplier</a>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="bg-gray-900 border border-gray-800 rounded-xl overflow-hidden">
    <form method="GET" class="flex items-center gap-3 p-4 border-b border-gray-800">
        <div class="flex items-center gap-2 bg-gray-800 border border-gray-700 rounded-lg px-3 py-2">
            <span class="text-gray-500 text-sm">🔍</span>
            <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search suppliers..." class="bg-transparent outline-none text-sm text-gray-200 placeholder-gray-600 w-48">
        </div>
        <select name="status" class="bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm text-gray-300 outline-none">
            <option value="">All Status</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>
        <button type="submit" class="bg-gray-700 hover:bg-gray-600 text-gray-200 text-xs px-3 py-2 rounded-lg">Filter</button>
    </form>
    <table class="w-full">
        <thead class="bg-gray-800 border-b border-gray-700">
            <tr>
                <th class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 px-4 py-3">Supplier</th>
                <th class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 px-4 py-3">Contact</th>
                <th class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 px-4 py-3">Country</th>
                <th class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 px-4 py-3">Credit Limit</th>
                <th class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 px-4 py-3">Terms</th>
                <th class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-800">
            <?php $__empty_1 = true; $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-800/40 transition-colors">
                <td class="px-4 py-3"><div class="text-sm font-medium"><?php echo e($supplier->name); ?></div><div class="text-xs text-gray-500 font-mono"><?php echo e($supplier->code); ?></div></td>
                <td class="px-4 py-3"><div class="text-sm"><?php echo e($supplier->contact_person); ?></div><div class="text-xs text-gray-500"><?php echo e($supplier->email); ?></div></td>
                <td class="px-4 py-3 text-sm text-gray-400"><?php echo e($supplier->country ?? 'N/A'); ?></td>
                <td class="px-4 py-3 text-sm font-mono">$<?php echo e(number_format($supplier->credit_limit)); ?></td>
                <td class="px-4 py-3 text-sm text-gray-400"><?php echo e($supplier->payment_terms); ?>d</td>
                <td class="px-4 py-3">
                    <?php if($supplier->status === 'active'): ?><span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-500/10 text-emerald-400">Active</span>
                    <?php else: ?><span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-gray-500/10 text-gray-400">Inactive</span>
                    <?php endif; ?>
                </td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-1.5 justify-end">
                        <a href="<?php echo e(route('suppliers.show',$supplier)); ?>" class="text-xs text-gray-400 px-2 py-1 bg-gray-800 hover:bg-gray-700 rounded">View</a>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('suppliers.edit')): ?><a href="<?php echo e(route('suppliers.edit',$supplier)); ?>" class="text-xs text-gray-400 px-2 py-1 bg-gray-800 hover:bg-gray-700 rounded">Edit</a><?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="7" class="px-4 py-12 text-center text-sm text-gray-600">No suppliers found</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="px-4 py-3 border-t border-gray-800 flex justify-between items-center text-xs text-gray-500">
        <span><?php echo e($suppliers->total()); ?> suppliers</span>
        <?php echo e($suppliers->withQueryString()->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/traxem_harze/Desktop/SIFAT/Projects/TRAXEM's Inventory/resources/views/suppliers/index.blade.php ENDPATH**/ ?>