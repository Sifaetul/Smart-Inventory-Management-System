<?php $__env->startSection('title','Purchase Orders'); ?>
<?php $__env->startSection('header-actions'); ?>
<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('orders.create')): ?>
<a href="<?php echo e(route('orders.create')); ?>" class="inline-flex items-center gap-1.5 bg-cyan-400 hover:bg-cyan-300 text-black text-xs font-semibold px-3 py-2 rounded-lg">+ New Order</a>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="bg-gray-900 border border-gray-800 rounded-xl overflow-hidden">
    <form method="GET" class="flex items-center gap-3 p-4 border-b border-gray-800">
        <div class="flex items-center gap-2 bg-gray-800 border border-gray-700 rounded-lg px-3 py-2">
            <span class="text-gray-500 text-sm">🔍</span>
            <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="PO number..." class="bg-transparent outline-none text-sm text-gray-200 placeholder-gray-600 w-40">
        </div>
        <select name="status" class="bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm text-gray-300 outline-none">
            <option value="">All Status</option>
            <?php $__currentLoopData = ['draft','pending','approved','ordered','partial','received','cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($s); ?>" <?php echo e(request('status')===$s?'selected':''); ?>><?php echo e(ucfirst($s)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <button type="submit" class="bg-gray-700 hover:bg-gray-600 text-gray-200 text-xs px-3 py-2 rounded-lg">Filter</button>
    </form>
    <table class="w-full">
        <thead class="bg-gray-800 border-b border-gray-700">
            <tr>
                <th class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 px-4 py-3">PO Number</th>
                <th class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 px-4 py-3">Supplier</th>
                <th class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 px-4 py-3">Total</th>
                <th class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 px-4 py-3">Order Date</th>
                <th class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 px-4 py-3">Expected</th>
                <th class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-800">
            <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
            $statusBadge = match($order->status){
                'draft'    =>'<span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-gray-500/10 text-gray-400">Draft</span>',
                'pending'  =>'<span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-yellow-400/10 text-yellow-400">Pending</span>',
                'approved' =>'<span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-blue-400/10 text-blue-400">Approved</span>',
                'ordered'  =>'<span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-cyan-400/10 text-cyan-400">Ordered</span>',
                'partial'  =>'<span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-orange-400/10 text-orange-400">Partial</span>',
                'received' =>'<span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-500/10 text-emerald-400">Received</span>',
                default    =>'<span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-red-500/10 text-red-400">Cancelled</span>',
            };
            ?>
            <tr class="hover:bg-gray-800/40 transition-colors">
                <td class="px-4 py-3 text-xs font-mono text-cyan-400"><?php echo e($order->po_number); ?></td>
                <td class="px-4 py-3 text-sm"><?php echo e($order->supplier->name); ?></td>
                <td class="px-4 py-3 text-sm font-mono">$<?php echo e(number_format($order->total_amount,2)); ?></td>
                <td class="px-4 py-3 text-xs font-mono text-gray-400"><?php echo e($order->order_date->format('Y-m-d')); ?></td>
                <td class="px-4 py-3 text-xs font-mono text-gray-400"><?php echo e($order->expected_date?->format('Y-m-d') ?? '—'); ?></td>
                <td class="px-4 py-3"><?php echo $statusBadge; ?></td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-1.5 justify-end">
                        <a href="<?php echo e(route('orders.show',$order)); ?>" class="text-xs text-gray-400 px-2 py-1 bg-gray-800 hover:bg-gray-700 rounded">View</a>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('orders.approve')): ?>
                        <?php if(in_array($order->status,['draft','pending'])): ?>
                        <form method="POST" action="<?php echo e(route('orders.approve',$order)); ?>"><?php echo csrf_field(); ?>
                            <button type="submit" class="text-xs text-emerald-400 px-2 py-1 bg-emerald-500/10 hover:bg-emerald-500/20 rounded">Approve</button>
                        </form>
                        <?php endif; ?>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('orders.receive')): ?>
                        <?php if(in_array($order->status,['approved','ordered','partial'])): ?>
                        <a href="<?php echo e(route('orders.receive',$order)); ?>" class="text-xs text-cyan-400 px-2 py-1 bg-cyan-400/10 hover:bg-cyan-400/20 rounded">Receive</a>
                        <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="7" class="px-4 py-12 text-center text-sm text-gray-600">No purchase orders</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="px-4 py-3 border-t border-gray-800 flex justify-between items-center text-xs text-gray-500">
        <span><?php echo e($orders->total()); ?> orders</span>
        <?php echo e($orders->withQueryString()->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/traxem_harze/Desktop/SIFAT/Projects/TRAXEM's Inventory/resources/views/orders/index.blade.php ENDPATH**/ ?>