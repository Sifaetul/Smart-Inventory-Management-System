<?php $__env->startSection('title',$product->name); ?>
<?php $__env->startSection('header-actions'); ?>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('products.edit')): ?>
    <a href="<?php echo e(route('products.edit',$product)); ?>" class="btn btn-secondary btn-sm">Edit</a>
    <?php endif; ?>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('products.delete')): ?>
    <form method="POST" action="<?php echo e(route('products.destroy',$product)); ?>" onsubmit="return confirm('Delete this product?')">
        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
    </form>
    <?php endif; ?>
    <a href="<?php echo e(route('products.index')); ?>" class="btn btn-secondary btn-sm">← Back</a>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="grid grid-cols-3 gap-6">
    <div class="col-span-2 space-y-5">
        <div class="card p-6">
            <div class="flex items-start justify-between mb-5">
                <div>
                    <h2 class="text-xl font-bold" style="color:var(--text)"><?php echo e($product->name); ?></h2>
                    <div class="text-sm font-mono mt-1" style="color:var(--text3)">
                        Product Code: <?php echo e($product->sku); ?><?php echo e($product->barcode ? ' · Barcode: '.$product->barcode : ''); ?>

                    </div>
                </div>
                <?php $badge = match($product->stock_status){
                    'out_of_stock'=>['text-red-400','bg-red-500/10','✗ Out of Stock'],
                    'low_stock'=>['text-yellow-400','bg-yellow-400/10','⚠ Low Stock'],
                    'overstock'=>['text-blue-400','bg-blue-400/10','↑ Overstock'],
                    default=>['text-emerald-400','bg-emerald-500/10','● Normal']
                }; ?>
                <span class="px-3 py-1 rounded-lg text-sm font-semibold <?php echo e($badge[0]); ?> <?php echo e($badge[1]); ?>"><?php echo e($badge[2]); ?></span>
            </div>
            <div class="grid grid-cols-3 gap-4 mb-5">
                <div class="rounded-lg p-4 text-center" style="background:var(--input)">
                    <div class="text-3xl font-bold font-mono <?php echo e($product->quantity<=0?'text-red-400':'text-emerald-400'); ?>"><?php echo e(number_format($product->quantity)); ?></div>
                    <div class="text-xs mt-1" style="color:var(--text3)">Current Stock (<?php echo e($product->unit); ?>)</div>
                </div>
                <div class="rounded-lg p-4 text-center" style="background:var(--input)">
                    <div class="text-2xl font-bold font-mono" style="color:var(--text)">$<?php echo e(number_format($product->unit_price,2)); ?></div>
                    <div class="text-xs mt-1" style="color:var(--text3)">Selling Price</div>
                </div>
                <div class="rounded-lg p-4 text-center" style="background:var(--input)">
                    <div class="text-2xl font-bold font-mono text-emerald-400">$<?php echo e(number_format($product->quantity * $product->unit_price, 2)); ?></div>
                    <div class="text-xs mt-1" style="color:var(--text3)">Total Stock Value</div>
                </div>
            </div>
            <?php if($product->description): ?>
            <p class="text-sm leading-relaxed" style="color:var(--text2)"><?php echo e($product->description); ?></p>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="card-header">
                <span class="card-title">Recent Transactions</span>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Type</th>
                        <th>Qty</th>
                        <th>By</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $recentTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $txn): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="text-xs font-mono" style="color:#22d3ee"><?php echo e($txn->reference_number); ?></td>
                        <td class="text-xs" style="color:var(--text2)"><?php echo e(strtoupper($txn->type)); ?></td>
                        <td class="text-sm font-mono <?php echo e($txn->quantity>0?'text-emerald-400':'text-red-400'); ?>"><?php echo e($txn->quantity>0?'+':''); ?><?php echo e($txn->quantity); ?></td>
                        <td class="text-xs" style="color:var(--text2)"><?php echo e($txn->user->name); ?></td>
                        <td class="text-xs font-mono" style="color:var(--text3)"><?php echo e($txn->transaction_date->format('Y-m-d H:i')); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-center py-6 text-sm" style="color:var(--text3)">No transactions yet</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="space-y-5">
        <div class="card p-5">
            <h3 class="font-semibold text-sm mb-4" style="color:var(--text)">Product Details</h3>
            <?php $__currentLoopData = [
                ['Category', $product->category->name],
                ['Location', $product->location ?? '—'],
                ['Unit', $product->unit],
                ['Low Stock At', $product->min_stock_level.' '.$product->unit],
                ['Reorder At', $product->reorder_point.' '.$product->unit],
                ['Max Qty', $product->max_stock_level.' '.$product->unit],
                ['Cost Price', '$'.number_format($product->cost_price,2)],
                ['Selling Price', '$'.number_format($product->unit_price,2)],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$k,$v]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="flex items-center justify-between py-2" style="border-bottom:1px solid var(--border)">
                <span class="text-xs" style="color:var(--text3)"><?php echo e($k); ?></span>
                <span class="text-xs font-medium font-mono" style="color:var(--text)"><?php echo e($v); ?></span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('stock.adjust')): ?>
        <div class="card p-5">
            <h3 class="font-semibold text-sm mb-4" style="color:var(--text)">Adjust Stock</h3>
            <form method="POST" action="<?php echo e(route('stock.adjust',$product)); ?>" class="space-y-3">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select w-full">
                        <?php $__currentLoopData = ['in'=>'Stock In','out'=>'Stock Out','adjustment'=>'Adjustment','damage'=>'Damage','return'=>'Return','transfer'=>'Transfer']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v=>$l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($v); ?>"><?php echo e($l); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label class="form-label">Quantity *</label>
                    <input type="number" name="quantity" min="1" required class="form-input font-mono">
                </div>
                <div>
                    <label class="form-label">Reason *</label>
                    <input type="text" name="reason" required class="form-input">
                </div>
                <button type="submit" class="btn btn-primary btn-md w-full justify-center">Save Adjustment</button>
            </form>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/traxem_harze/Desktop/TRAXEM's Inventory copy/resources/views/products/show.blade.php ENDPATH**/ ?>