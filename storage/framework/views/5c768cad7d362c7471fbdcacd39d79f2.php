<?php $__env->startSection('title','Stock Valuation'); ?>
<?php $__env->startSection('header-actions'); ?>
<a href="<?php echo e(route('reports.movement')); ?>" class="btn btn-secondary btn-sm">Movement</a>
<a href="<?php echo e(route('reports.suppliers')); ?>" class="btn btn-secondary btn-sm">Suppliers</a>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="grid grid-cols-2 gap-4 mb-6">
  <div class="stat-card border-t-2 border-t-emerald-500">
    <div class="form-label mb-2">Total Cost Value</div>
    <div class="text-3xl font-bold font-mono text-emerald-400">$<?php echo e(number_format($totalCostValue,2)); ?></div>
    <div class="text-xs text-gray-500 mt-1">At cost price</div>
  </div>
  <div class="stat-card border-t-2 border-t-cyan-500">
    <div class="form-label mb-2">Total Retail Value</div>
    <div class="text-3xl font-bold font-mono text-cyan-400">$<?php echo e(number_format($totalRetailValue,2)); ?></div>
    <div class="text-xs text-gray-500 mt-1">At selling price</div>
  </div>
</div>

<div class="mb-4 card overflow-hidden">
  <div class="card-header"><span class="card-title">By Category</span></div>
  <table>
    <thead><tr><th>Category</th><th>Cost Value</th><th>Retail Value</th><th>Margin</th></tr></thead>
    <tbody>
      <?php $__currentLoopData = $byCategory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php $margin = $cat->retail_value > 0 ? round(($cat->retail_value - $cat->cost_value) / $cat->retail_value * 100,1) : 0; ?>
      <tr>
        <td class="font-medium"><?php echo e($cat->name); ?></td>
        <td class="font-mono text-emerald-400">$<?php echo e(number_format($cat->cost_value,0)); ?></td>
        <td class="font-mono text-cyan-400">$<?php echo e(number_format($cat->retail_value,0)); ?></td>
        <td><span class="badge <?php echo e($margin > 30 ? 'badge-success' : 'badge-warning'); ?>"><?php echo e($margin); ?>%</span></td>
      </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
  </table>
</div>

<div class="card overflow-hidden">
  <div class="card-header"><span class="card-title">Product Breakdown (<?php echo e($products->count()); ?> items)</span></div>
  <table>
    <thead><tr><th>Product</th><th>Category</th><th>Qty</th><th>Cost Price</th><th>Stock Value</th><th>% of Total</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <?php $sv = $product->quantity * $product->cost_price; $pct = $totalCostValue > 0 ? round($sv / $totalCostValue * 100, 1) : 0; ?>
      <tr>
        <td><div class="font-medium"><?php echo e($product->name); ?></div><div class="text-xs text-gray-500 font-mono"><?php echo e($product->sku); ?></div></td>
        <td class="text-gray-400 text-sm"><?php echo e($product->category->name); ?></td>
        <td class="font-mono"><?php echo e(number_format($product->quantity)); ?> <?php echo e($product->unit); ?></td>
        <td class="font-mono">$<?php echo e(number_format($product->cost_price,2)); ?></td>
        <td class="font-mono font-semibold text-emerald-400">$<?php echo e(number_format($sv,2)); ?></td>
        <td>
          <div class="flex items-center gap-2">
            <div class="w-16 h-1.5 rounded-full bg-gray-700 overflow-hidden"><div class="h-full bg-emerald-500 rounded-full" style="width:<?php echo e(min(100,$pct)); ?>%"></div></div>
            <span class="text-xs font-mono text-gray-400"><?php echo e($pct); ?>%</span>
          </div>
        </td>
      </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <tr><td colspan="6" class="text-center py-10 text-gray-500">No data</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/traxem_harze/Desktop/SIFAT/Projects/TRAXEM's Inventory/resources/views/reports/valuation.blade.php ENDPATH**/ ?>