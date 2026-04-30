<?php $__env->startSection('title','Add Product'); ?>
<?php $__env->startSection('header-actions'); ?>
<a href="<?php echo e(route('products.index')); ?>" class="btn btn-secondary btn-sm">← Back</a>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="card max-w-3xl">
    <div class="card-header"><span class="card-title">New Product</span></div>
    <form method="POST" action="<?php echo e(route('products.store')); ?>" class="p-6 space-y-6">
        <?php echo csrf_field(); ?>

        <?php if($errors->any()): ?>
        <div class="px-4 py-3 rounded-lg text-sm" style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);color:#f87171">
            <ul class="list-disc list-inside space-y-1">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        <?php endif; ?>

        
        <div class="space-y-4">
            <h2 class="text-xs font-semibold uppercase tracking-wider" style="color:var(--text3)">Basic Info</h2>
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1.5 col-span-2">
                    <label class="form-label">Product Name *</label>
                    <input type="text" name="name" value="<?php echo e(old('name')); ?>" required class="form-input">
                </div>
                <div class="space-y-1.5">
                    <label class="form-label">Product Code *</label>
                    <input type="text" name="sku" value="<?php echo e(old('sku')); ?>" required placeholder="e.g. PH-001" class="form-input font-mono">
                </div>
                <div class="space-y-1.5">
                    <label class="form-label">Barcode</label>
                    <input type="text" name="barcode" value="<?php echo e(old('barcode')); ?>" class="form-input font-mono">
                </div>
                <div class="space-y-1.5">
                    <label class="form-label">Category *</label>
                    <select name="category_id" required class="form-select w-full">
                        <option value="">Select category</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cat->id); ?>" <?php echo e(old('category_id')==$cat->id?'selected':''); ?>><?php echo e($cat->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="form-label">Supplier</label>
                    <select name="supplier_id" class="form-select w-full">
                        <option value="">Select supplier</option>
                        <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($sup->id); ?>" <?php echo e(old('supplier_id')==$sup->id?'selected':''); ?>><?php echo e($sup->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="space-y-1.5 col-span-2">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="3" class="form-textarea"><?php echo e(old('description')); ?></textarea>
                </div>
            </div>
        </div>

        
        <div class="space-y-4">
            <h2 class="text-xs font-semibold uppercase tracking-wider" style="color:var(--text3)">Pricing</h2>
            <div class="grid grid-cols-3 gap-4">
                <div class="space-y-1.5">
                    <label class="form-label">Cost Price *</label>
                    <input type="number" name="cost_price" value="<?php echo e(old('cost_price',0)); ?>" step="0.01" min="0" required class="form-input font-mono">
                </div>
                <div class="space-y-1.5">
                    <label class="form-label">Selling Price *</label>
                    <input type="number" name="unit_price" value="<?php echo e(old('unit_price',0)); ?>" step="0.01" min="0" required class="form-input font-mono">
                </div>
                <div class="space-y-1.5">
                    <label class="form-label">Unit</label>
                    <select name="unit" class="form-select w-full">
                        <?php $__currentLoopData = ['pcs','kg','liter','pairs','sheets','boxes','rolls','meters']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($u); ?>" <?php echo e(old('unit','pcs')==$u?'selected':''); ?>><?php echo e($u); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>
        </div>

        
        <div class="space-y-4">
            <h2 class="text-xs font-semibold uppercase tracking-wider" style="color:var(--text3)">Stock Levels</h2>
            <div class="grid grid-cols-4 gap-4">
                <?php $__currentLoopData = [['quantity','Starting Qty',0],['min_stock_level','Low Stock At',5],['reorder_point','Reorder At',20],['max_stock_level','Max Qty',1000]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$n,$l,$d]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="space-y-1.5">
                    <label class="form-label"><?php echo e($l); ?> *</label>
                    <input type="number" name="<?php echo e($n); ?>" value="<?php echo e(old($n,$d)); ?>" min="0" required class="form-input font-mono">
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        
        <div class="space-y-4">
            <h2 class="text-xs font-semibold uppercase tracking-wider" style="color:var(--text3)">Location</h2>
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="form-label">Warehouse Location</label>
                    <input type="text" name="location" value="<?php echo e(old('location')); ?>" placeholder="e.g. A1-B2" class="form-input font-mono">
                </div>
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn btn-primary btn-md">Save Product</button>
            <a href="<?php echo e(route('products.index')); ?>" class="btn btn-secondary btn-md">Cancel</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/traxem_harze/Desktop/TRAXEM's Inventory copy/resources/views/products/create.blade.php ENDPATH**/ ?>