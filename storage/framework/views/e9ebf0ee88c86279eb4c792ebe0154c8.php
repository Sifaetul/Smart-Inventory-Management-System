<?php $__env->startSection('title','PO — '.$order->po_number); ?>
<?php $__env->startSection('header-actions'); ?>
<a href="<?php echo e(route('orders.index')); ?>" class="btn btn-secondary btn-sm">← Back</a>
<?php if(in_array($order->status,['approved','ordered','partial'])): ?>
<a href="<?php echo e(route('orders.receive',$order)); ?>" class="btn btn-primary btn-sm">📥 Receive Stock</a>
<?php endif; ?>
<?php if(in_array($order->status,['draft','pending'])): ?>
<form method="POST" action="<?php echo e(route('orders.approve',$order)); ?>" class="inline"><?php echo csrf_field(); ?>
  <button class="btn btn-success btn-sm">✓ Approve</button>
</form>
<?php endif; ?>
<?php if(!in_array($order->status,['received','cancelled'])): ?>
<form method="POST" action="<?php echo e(route('orders.cancel',$order)); ?>" class="inline" onsubmit="return confirm('Cancel this order?')"><?php echo csrf_field(); ?>
  <button class="btn btn-danger btn-sm">✗ Cancel</button>
</form>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="grid grid-cols-3 gap-6">
  <div class="col-span-2 space-y-4">
    <div class="card">
      <div class="card-header"><span class="card-title">Order Items</span></div>
      <table>
        <thead><tr><th>Product</th><th>SKU</th><th>Ordered</th><th>Received</th><th>Unit Price</th><th>Total</th></tr></thead>
        <tbody>
          <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <tr>
            <td class="font-medium"><?php echo e($item->product->name); ?></td>
            <td class="font-mono text-xs text-gray-400"><?php echo e($item->product->sku); ?></td>
            <td class="font-mono"><?php echo e($item->quantity_ordered); ?></td>
            <td class="font-mono <?php echo e($item->quantity_received >= $item->quantity_ordered ? 'text-emerald-400' : 'text-yellow-400'); ?>"><?php echo e($item->quantity_received); ?></td>
            <td class="font-mono">$<?php echo e(number_format($item->unit_price,2)); ?></td>
            <td class="font-mono">$<?php echo e(number_format($item->total_price,2)); ?></td>
          </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
      <div class="px-5 py-4 border-t border-gray-800 flex justify-end">
        <div class="space-y-1.5 text-sm w-56">
          <div class="flex justify-between text-gray-400"><span>Subtotal</span><span class="font-mono">$<?php echo e(number_format($order->subtotal,2)); ?></span></div>
          <div class="flex justify-between text-gray-400"><span>Tax</span><span class="font-mono">$<?php echo e(number_format($order->tax_amount,2)); ?></span></div>
          <div class="flex justify-between font-bold text-white pt-1.5 border-t border-gray-700"><span>Total</span><span class="font-mono text-cyan-400 text-base">$<?php echo e(number_format($order->total_amount,2)); ?></span></div>
        </div>
      </div>
    </div>
    <?php if($order->notes): ?>
    <div class="card p-5"><p class="form-label mb-2">Notes</p><p class="text-sm text-gray-300"><?php echo e($order->notes); ?></p></div>
    <?php endif; ?>
  </div>
  <div class="space-y-4">
    <div class="card p-5">
      <p class="form-label mb-3">Order Status</p>
      <?php $sm=['draft'=>['badge-gray','Draft'],'pending'=>['badge-warning','Pending'],'approved'=>['badge-info','Approved'],'ordered'=>['badge-info','Ordered'],'partial'=>['badge-warning','Partial'],'received'=>['badge-success','Received'],'cancelled'=>['badge-danger','Cancelled']];[$cls,$lbl]=$sm[$order->status]??['badge-gray',$order->status]; ?>
      <span class="badge <?php echo e($cls); ?> text-sm px-3 py-1"><?php echo e($lbl); ?></span>
      <div class="mt-4 space-y-2 text-xs">
        <div class="flex justify-between"><span class="text-gray-500">PO Number</span><span class="font-mono text-cyan-400"><?php echo e($order->po_number); ?></span></div>
        <div class="flex justify-between"><span class="text-gray-500">Order Date</span><span class="font-mono"><?php echo e($order->order_date->format('Y-m-d')); ?></span></div>
        <?php if($order->expected_date): ?><div class="flex justify-between"><span class="text-gray-500">Expected</span><span class="font-mono <?php echo e($order->expected_date < now() && !in_array($order->status,['received','cancelled']) ? 'text-red-400' : ''); ?>"><?php echo e($order->expected_date->format('Y-m-d')); ?></span></div><?php endif; ?>
        <?php if($order->received_date): ?><div class="flex justify-between"><span class="text-gray-500">Received</span><span class="font-mono text-emerald-400"><?php echo e($order->received_date->format('Y-m-d')); ?></span></div><?php endif; ?>
        <div class="flex justify-between"><span class="text-gray-500">Created by</span><span><?php echo e($order->user->name); ?></span></div>
        <?php if($order->approvedBy): ?><div class="flex justify-between"><span class="text-gray-500">Approved by</span><span><?php echo e($order->approvedBy->name); ?></span></div><?php endif; ?>
      </div>
    </div>
    <div class="card p-5">
      <p class="form-label mb-3">Supplier</p>
      <div class="font-semibold text-sm"><?php echo e($order->supplier->name); ?></div>
      <div class="text-xs text-gray-400 mt-1"><?php echo e($order->supplier->contact_person); ?></div>
      <div class="text-xs text-gray-400"><?php echo e($order->supplier->email); ?></div>
      <a href="<?php echo e(route('suppliers.show',$order->supplier)); ?>" class="text-xs text-cyan-400 hover:underline mt-2 inline-block">View Supplier →</a>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/traxem_harze/Desktop/TRAXEM's Inventory copy/resources/views/orders/show.blade.php ENDPATH**/ ?>