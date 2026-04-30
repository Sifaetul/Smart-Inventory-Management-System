<?php $__env->startSection('title', isset($product) ? 'Edit Product' : 'Add Product'); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <a href="<?php echo e(route('products.index')); ?>" class="btn btn-secondary btn-sm">← Back to Products</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto">
    <form method="POST"
          action="<?php echo e(isset($product) ? route('products.update', $product) : route('products.store')); ?>"
          enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php if(isset($product)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

        <?php if($errors->any()): ?>
        <div class="mb-5 p-4 rounded-xl text-sm" style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);color:#f87171">
            <ul class="list-disc list-inside space-y-1">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <li><?php echo e($e); ?></li> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        <?php endif; ?>

        
        <div class="card mb-5">
            <div class="card-header"><span class="card-title">📦 Basic Information</span></div>
            <div class="p-5 grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="form-label">Product Name *</label>
                    <input type="text" name="name" value="<?php echo e(old('name', $product->name ?? '')); ?>"
                           class="form-input" placeholder="e.g. Hydraulic Pump 200L" required>
                </div>
                <div>
                    <label class="form-label">Product Code *</label>
                    <input type="text" name="sku" value="<?php echo e(old('sku', $product->sku ?? '')); ?>"
                           class="form-input font-mono" placeholder="e.g. HYD-001" required>
                </div>
                <div>
                    <label class="form-label">Barcode</label>
                    <input type="text" name="barcode" value="<?php echo e(old('barcode', $product->barcode ?? '')); ?>"
                           class="form-input font-mono" placeholder="Scan or enter">
                </div>
                <div>
                    <label class="form-label">Category *</label>
                    <select name="category_id" class="form-select w-full" required>
                        <option value="">Select category…</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cat->id); ?>" <?php echo e(old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : ''); ?>>
                            <?php echo e($cat->name); ?>

                        </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label class="form-label">Unit *</label>
                    <select name="unit" class="form-select w-full">
                        <?php $__currentLoopData = ['pcs','kg','liter','pairs','sheets','boxes','rolls','meters']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($u); ?>" <?php echo e(old('unit', $product->unit ?? 'pcs') === $u ? 'selected' : ''); ?>><?php echo e($u); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-textarea" rows="3"
                              placeholder="Product description…"><?php echo e(old('description', $product->description ?? '')); ?></textarea>
                </div>
            </div>
        </div>

        
        <div class="card mb-5">
            <div class="card-header"><span class="card-title">💰 Pricing</span></div>
            <div class="p-5 grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Selling Price ($) *</label>
                    <input type="number" step="0.01" min="0" name="unit_price"
                           value="<?php echo e(old('unit_price', $product->unit_price ?? '')); ?>"
                           class="form-input font-mono" required>
                </div>
                <div>
                    <label class="form-label">Cost Price ($) *</label>
                    <input type="number" step="0.01" min="0" name="cost_price"
                           value="<?php echo e(old('cost_price', $product->cost_price ?? '')); ?>"
                           class="form-input font-mono" required>
                </div>
            </div>
        </div>

        
        <div class="card mb-5">
            <div class="card-header"><span class="card-title">📊 Stock Configuration</span></div>
            <div class="p-5 grid grid-cols-2 gap-4">
                <?php if(!isset($product)): ?>
                <div>
                    <label class="form-label">Starting Qty *</label>
                    <input type="number" min="0" name="quantity"
                           value="<?php echo e(old('quantity', 0)); ?>"
                           class="form-input font-mono" required>
                </div>
                <?php endif; ?>
                <div>
                    <label class="form-label">Low Stock At *</label>
                    <input type="number" min="0" name="min_stock_level"
                           value="<?php echo e(old('min_stock_level', $product->min_stock_level ?? 5)); ?>"
                           class="form-input font-mono" required>
                </div>
                <div>
                    <label class="form-label">Max Qty *</label>
                    <input type="number" min="1" name="max_stock_level"
                           value="<?php echo e(old('max_stock_level', $product->max_stock_level ?? 1000)); ?>"
                           class="form-input font-mono" required>
                </div>
                <div>
                    <label class="form-label">Reorder At *</label>
                    <input type="number" min="0" name="reorder_point"
                           value="<?php echo e(old('reorder_point', $product->reorder_point ?? 20)); ?>"
                           class="form-input font-mono" required>
                </div>
                <div>
                    <label class="form-label">Warehouse Location</label>
                    <input type="text" name="location"
                           value="<?php echo e(old('location', $product->location ?? '')); ?>"
                           class="form-input font-mono" placeholder="e.g. A-01-01">
                    <p class="text-xs mt-1" style="color:var(--text3)">Format: Zone-Row-Bin</p>
                </div>
                <div>
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-select w-full">
                        <option value="active"       <?php echo e(old('status', $product->status ?? 'active') === 'active'       ? 'selected' : ''); ?>>Active</option>
                        <option value="inactive"     <?php echo e(old('status', $product->status ?? '')       === 'inactive'     ? 'selected' : ''); ?>>Inactive</option>
                        <option value="discontinued" <?php echo e(old('status', $product->status ?? '')       === 'discontinued' ? 'selected' : ''); ?>>Discontinued</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="flex gap-3 justify-end">
            <a href="<?php echo e(route('products.index')); ?>" class="btn btn-secondary btn-md">Cancel</a>
            <button type="submit" class="btn btn-primary btn-md">
                <?php echo e(isset($product) ? '✓ Update Product' : '+ Create Product'); ?>

            </button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/traxem_harze/Desktop/TRAXEM's Inventory copy/resources/views/products/edit.blade.php ENDPATH**/ ?>