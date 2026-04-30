<?php $__env->startSection('title','Products'); ?>
<?php $__env->startSection('header-actions'); ?>
<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('products.create')): ?>
<a href="<?php echo e(route('products.create')); ?>" class="btn btn-primary btn-sm">+ Add Product</a>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
    <form method="GET" class="flex items-center flex-wrap gap-3 p-4" style="border-bottom:1px solid var(--border)">
        <div class="flex items-center gap-2 rounded-lg px-3 py-2 flex-1 max-w-xs" style="background:var(--input);border:1px solid var(--border)">
            <span style="color:var(--text3)">🔍</span>
            <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Name, SKU, barcode…"
                class="bg-transparent outline-none text-sm flex-1" style="color:var(--text)">
        </div>
        <select name="category_id" class="form-select text-sm py-2">
            <option value="">All Categories</option>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($id); ?>" <?php echo e(request('category_id')==$id?'selected':''); ?>><?php echo e($name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <select name="stock_status" class="form-select text-sm py-2">
            <option value="">All Stock</option>
            <option value="out" <?php echo e(request('stock_status')=='out'?'selected':''); ?>>Out of Stock</option>
            <option value="low" <?php echo e(request('stock_status')=='low'?'selected':''); ?>>Low Stock</option>
            <option value="over" <?php echo e(request('stock_status')=='over'?'selected':''); ?>>Overstock</option>
        </select>
        <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
        <?php if(request()->hasAny(['search','category_id','stock_status'])): ?>
        <a href="<?php echo e(route('products.index')); ?>" class="text-xs" style="color:var(--text3)">✕ Clear</a>
        <?php endif; ?>
    </form>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Category</th>
                <th>Stock</th>
                <th>Location</th>
                <th>Unit Price</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $pct = $product->max_stock_level>0 ? min(100,round($product->quantity/$product->max_stock_level*100)) : 0;
                $barColor = match($product->stock_status){
                    'out_of_stock' => '#ef4444',
                    'low_stock'    => '#facc15',
                    default        => '#10b981'
                };
            ?>
            <tr>
                <td>
                    <div class="font-medium text-sm" style="color:var(--text)"><?php echo e($product->name); ?></div>
                    <div class="text-xs font-mono" style="color:var(--text3)"><?php echo e($product->sku); ?></div>
                </td>
                <td style="color:var(--text2)"><?php echo e($product->category->name); ?></td>
                <td>
                    <div class="flex items-center gap-2">
                        <div class="w-16 h-1.5 rounded-full overflow-hidden" style="background:var(--border)">
                            <div class="h-full rounded-full" style="width:<?php echo e($pct); ?>%;background:<?php echo e($barColor); ?>"></div>
                        </div>
                        <span class="text-sm font-mono" style="color:<?php echo e($product->quantity<=0 ? '#f87171' : 'var(--text)'); ?>">
                            <?php echo e(number_format($product->quantity)); ?> <?php echo e($product->unit); ?>

                        </span>
                    </div>
                </td>
                <td class="text-xs font-mono" style="color:var(--text3)"><?php echo e($product->location ?? '—'); ?></td>
                <td class="text-sm font-mono" style="color:var(--text2)">$<?php echo e(number_format($product->unit_price,2)); ?></td>
                <td>
                    <?php if($product->stock_status === 'out_of_stock'): ?>
                        <span class="badge badge-danger">✗ Out</span>
                    <?php elseif($product->stock_status === 'low_stock'): ?>
                        <span class="badge badge-warning">⚠ Low</span>
                    <?php elseif($product->stock_status === 'overstock'): ?>
                        <span class="badge badge-info">↑ Over</span>
                    <?php else: ?>
                        <span class="badge badge-success">● OK</span>
                    <?php endif; ?>
                </td>
                <td>
                    <div class="flex items-center gap-1.5 justify-end">
                        <a href="<?php echo e(route('products.show',$product)); ?>" class="btn btn-secondary btn-sm">View</a>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('products.edit')): ?>
                        <a href="<?php echo e(route('products.edit',$product)); ?>" class="btn btn-secondary btn-sm">Edit</a>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="7" class="text-center py-12 text-sm" style="color:var(--text3)">No products found</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="px-4 py-3 flex items-center justify-between text-xs" style="border-top:1px solid var(--border);color:var(--text3)">
        <span><?php echo e($products->total()); ?> products</span>
        <?php echo e($products->withQueryString()->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/traxem_harze/Desktop/SIFAT/Projects/TRAXEM's Inventory/resources/views/products/index.blade.php ENDPATH**/ ?>