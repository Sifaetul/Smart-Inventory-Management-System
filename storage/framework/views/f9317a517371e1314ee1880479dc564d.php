<?php $__env->startSection('title','New Purchase Order'); ?>
<?php $__env->startSection('header-actions'); ?>
<a href="<?php echo e(route('orders.index')); ?>" class="text-xs text-gray-400 px-3 py-2 bg-gray-800 hover:bg-gray-700 rounded-lg">Back</a>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="max-w-4xl">
<form method="POST" action="<?php echo e(route('orders.store')); ?>" class="space-y-5">
    <?php echo csrf_field(); ?>
    <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 space-y-4">
        <h2 class="text-xs font-semibold uppercase tracking-wider text-gray-500">Order Details</h2>
        <div class="grid grid-cols-3 gap-4">
            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-gray-400">Supplier *</label>
                <select name="supplier_id" required class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2.5 text-sm outline-none focus:border-cyan-500">
                    <option value="">Select supplier...</option>
                    <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($supplier->id); ?>"><?php echo e($supplier->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-gray-400">Order Date *</label>
                <input type="date" name="order_date" value="<?php echo e(today()->toDateString()); ?>" required class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2.5 text-sm outline-none focus:border-cyan-500">
            </div>
            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-gray-400">Expected Delivery</label>
                <input type="date" name="expected_date" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2.5 text-sm outline-none focus:border-cyan-500">
            </div>
        </div>
        <div class="space-y-1.5">
            <label class="text-xs font-semibold text-gray-400">Notes</label>
            <textarea name="notes" rows="2" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2.5 text-sm outline-none focus:border-cyan-500 resize-none"></textarea>
        </div>
    </div>
    <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-gray-500">Order Items</h2>
            <button type="button" onclick="addItem()" class="text-xs bg-cyan-400/10 text-cyan-400 hover:bg-cyan-400/20 px-3 py-1.5 rounded-lg">+ Add Item</button>
        </div>
        <table class="w-full mb-3">
            <thead><tr class="text-[11px] font-semibold uppercase tracking-wider text-gray-500 border-b border-gray-800">
                <th class="text-left py-2 pr-3">Product</th>
                <th class="text-left py-2 pr-3 w-28">Quantity</th>
                <th class="text-left py-2 pr-3 w-36">Unit Cost ($)</th>
                <th class="text-left py-2 w-32">Total</th>
                <th class="w-8"></th>
            </tr></thead>
            <tbody id="itemsTable">
                <tr class="item-row border-b border-gray-800/50">
                    <td class="py-2 pr-3"><select name="items[0][product_id]" required class="w-full bg-gray-800 border border-gray-700 rounded px-2 py-2 text-sm outline-none focus:border-cyan-500">
                        <option value="">Select product...</option>
                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($p->id); ?>" data-cost="<?php echo e($p->cost_price); ?>"><?php echo e($p->name); ?> (<?php echo e($p->sku); ?>)</option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select></td>
                    <td class="py-2 pr-3"><input type="number" name="items[0][quantity]" min="1" required class="w-full bg-gray-800 border border-gray-700 rounded px-2 py-2 text-sm font-mono outline-none focus:border-cyan-500 qty-input" oninput="updateTotal(this)"></td>
                    <td class="py-2 pr-3"><input type="number" name="items[0][unit_cost]" step="0.01" min="0" required class="w-full bg-gray-800 border border-gray-700 rounded px-2 py-2 text-sm font-mono outline-none focus:border-cyan-500 cost-input" oninput="updateTotal(this)"></td>
                    <td class="py-2 text-sm font-mono text-emerald-400 row-total">$0.00</td>
                    <td class="py-2 pl-2"><button type="button" onclick="removeRow(this)" class="text-red-400 hover:text-red-300 text-lg">×</button></td>
                </tr>
            </tbody>
        </table>
        <div class="flex justify-end text-sm font-semibold border-t border-gray-800 pt-3">
            Total: <span id="grandTotal" class="ml-2 font-mono text-emerald-400">$0.00</span>
        </div>
    </div>
    <div class="flex gap-3">
        <button type="submit" class="bg-cyan-400 hover:bg-cyan-300 text-black font-semibold px-6 py-2.5 rounded-lg text-sm">Submit Order</button>
        <a href="<?php echo e(route('orders.index')); ?>" class="text-gray-400 px-6 py-2.5 bg-gray-800 hover:bg-gray-700 rounded-lg text-sm">Cancel</a>
    </div>
</form>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<?php
$productJson = $products->map(function($p) {
    return [
        'id'   => $p->id,
        'name' => $p->name,
        'sku'  => $p->sku,
        'cost' => $p->cost_price,
    ];
})->values();
?>
<script>
let rowCount = 1;
const productData = <?php echo json_encode($productJson, 15, 512) ?>;

function addItem(){
    const t = document.getElementById('itemsTable');
    const i = rowCount++;
    const opts = productData.map(p=>`<option value="${p.id}" data-cost="${p.cost}">${p.name} (${p.sku})</option>`).join('');
    t.insertAdjacentHTML('beforeend',`<tr class="item-row border-b border-gray-800/50">
        <td class="py-2 pr-3"><select name="items[${i}][product_id]" required class="w-full bg-gray-800 border border-gray-700 rounded px-2 py-2 text-sm outline-none focus:border-cyan-500">
            <option value="">Select...</option>${opts}</select></td>
        <td class="py-2 pr-3"><input type="number" name="items[${i}][quantity]" min="1" required class="w-full bg-gray-800 border border-gray-700 rounded px-2 py-2 text-sm font-mono outline-none focus:border-cyan-500 qty-input" oninput="updateTotal(this)"></td>
        <td class="py-2 pr-3"><input type="number" name="items[${i}][unit_cost]" step="0.01" min="0" required class="w-full bg-gray-800 border border-gray-700 rounded px-2 py-2 text-sm font-mono outline-none focus:border-cyan-500 cost-input" oninput="updateTotal(this)"></td>
        <td class="py-2 text-sm font-mono text-emerald-400 row-total">$0.00</td>
        <td class="py-2 pl-2"><button type="button" onclick="removeRow(this)" class="text-red-400 hover:text-red-300 text-lg">×</button></td>
    </tr>`);
}
function removeRow(btn){ btn.closest('tr').remove(); recalc(); }
function updateTotal(input){ recalc(); }
function recalc(){
    let grand=0;
    document.querySelectorAll('.item-row').forEach(row=>{
        const q=parseFloat(row.querySelector('.qty-input')?.value)||0;
        const c=parseFloat(row.querySelector('.cost-input')?.value)||0;
        const t=q*c; grand+=t;
        row.querySelector('.row-total').textContent='$'+t.toFixed(2);
    });
    document.getElementById('grandTotal').textContent='$'+grand.toFixed(2);
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/traxem_harze/Desktop/TRAXEM's Inventory copy/resources/views/orders/create.blade.php ENDPATH**/ ?>