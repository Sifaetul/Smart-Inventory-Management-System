<?php $__env->startSection('title','Dashboard'); ?>
<?php $__env->startSection('content'); ?>


<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 mb-4">
<?php
$items = [
    ['Total Products', number_format($stats['total_products']), 'In your inventory', '#22d3ee'],
    ['Stock Value', '$'.number_format($stats['total_stock_value'],0), 'Total inventory worth', '#34d399'],
    ['Low / Out', $stats['low_stock_count']+$stats['out_of_stock'], $stats['out_of_stock'].' out of stock', '#f87171'],
    ['Pending Orders', $stats['pending_orders'], 'Awaiting action', '#fbbf24'],
    ['Suppliers', $stats['active_suppliers'], 'Active vendors', '#a78bfa'],
    ['Alerts', $stats['unresolved_alerts'], 'Unresolved', '#fb923c'],
];
?>
<?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$lbl,$val,$sub,$color]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="stat-card" style="border-top:2px solid <?php echo e($color); ?>">
    <div class="text-[10px] font-semibold uppercase tracking-widest mb-1" style="color:var(--text3)"><?php echo e($lbl); ?></div>
    <div class="text-2xl font-bold font-mono" style="color:<?php echo e($color); ?>"><?php echo e($val); ?></div>
    <div class="text-[11px] mt-0.5" style="color:var(--text3)"><?php echo e($sub); ?></div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


<div class="grid grid-cols-3 gap-4 mb-4">
    <div class="card col-span-2">
        <div class="card-header">
            <span class="card-title">Stock Movement — Last 30 Days</span>
            <div class="flex gap-3 text-xs"><span style="color:#34d399">● In</span><span style="color:#f87171">● Out</span></div>
        </div>
        <div class="p-4" style="height:200px"><canvas id="movChart"></canvas></div>
    </div>
    <div class="card">
        <div class="card-header"><span class="card-title">By Category</span></div>
        <div class="p-4">
            <div style="height:140px"><canvas id="catChart"></canvas></div>
            <div class="mt-3 space-y-1.5">
                <?php $__empty_1 = true; $__currentLoopData = $categoryDistribution; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-center gap-2 text-xs">
                    <div class="w-2 h-2 rounded-sm flex-shrink-0" style="background:<?php echo e(['#06b6d4','#f59e0b','#10b981','#3b82f6','#ef4444'][$i % 5]); ?>"></div>
                    <span class="flex-1 truncate" style="color:var(--text2)"><?php echo e($cat->name); ?></span>
                    <span class="font-mono font-semibold" style="color:var(--text)">$<?php echo e(number_format($cat->value/1000,1)); ?>K</span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-xs text-center py-2" style="color:var(--text3)">No data</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>


<div class="grid grid-cols-2 gap-4">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Top Active Products (30d)</span>
            <span class="text-xs" style="color:var(--text3)">Most sold this month</span>
        </div>
        <?php $__empty_1 = true; $__currentLoopData = $topProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="flex items-center gap-3 px-4 py-2.5" style="<?php echo e(!$loop->last ? 'border-bottom:1px solid var(--border)' : ''); ?>">
            <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0"
                style="background:<?php echo e($i===0?'rgba(34,211,238,0.15)':($i===1?'rgba(251,191,36,0.15)':($i===2?'rgba(251,146,60,0.15)':'rgba(107,114,128,0.1)'))); ?>;
                       color:<?php echo e($i===0?'#22d3ee':($i===1?'#fbbf24':($i===2?'#fb923c':'var(--text3)'))); ?>">
                <?php echo e($i+1); ?>

            </div>
            <div class="flex-1 min-w-0">
                <div class="text-sm font-medium truncate" style="color:var(--text)"><?php echo e($p->name); ?></div>
                <div class="text-xs" style="color:var(--text3)"><?php echo e($p->category->name ?? 'Uncategorized'); ?></div>
            </div>
            <div class="text-right flex-shrink-0">
                <div class="text-sm font-mono font-semibold" style="color:#22d3ee"><?php echo e($p->out_qty ?? 0); ?> sold</div>
                <div class="text-xs" style="color:var(--text3)"><?php echo e($p->quantity); ?> left in stock</div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="px-4 py-6 text-center text-sm" style="color:var(--text3)">No activity in last 30 days</div>
        <?php endif; ?>
    </div>
    <div class="card">
        <div class="card-header">
            <span class="card-title">Recent Alerts</span>
            <a href="<?php echo e(route('alerts.index')); ?>" class="text-xs" style="color:var(--accent)">View all →</a>
        </div>
        <?php $__empty_1 = true; $__currentLoopData = $recentAlerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="flex items-start gap-3 px-4 py-2.5" style="<?php echo e(!$loop->last ? 'border-bottom:1px solid var(--border)' : ''); ?>">
            <div class="w-2 h-2 rounded-full mt-1.5 flex-shrink-0"
                style="background:<?php echo e($alert->severity==='critical'?'#f87171':($alert->severity==='warning'?'#fbbf24':'#22d3ee')); ?>"></div>
            <div class="flex-1 min-w-0">
                <div class="text-xs font-semibold mb-0.5"
                    style="color:<?php echo e($alert->severity==='critical'?'#f87171':($alert->severity==='warning'?'#fbbf24':'#22d3ee')); ?>">
                    <?php echo e(ucfirst($alert->severity)); ?>

                </div>
                <div class="text-sm leading-snug" style="color:var(--text)"><?php echo e($alert->message); ?></div>
                <div class="text-[11px] mt-0.5" style="color:var(--text3)"><?php echo e($alert->created_at->diffForHumans()); ?></div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="px-4 py-6 text-center text-sm" style="color:var(--text3)">✓ No unresolved alerts</div>
        <?php endif; ?>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
const isDark = () => document.body.classList.contains('dark');
const gridColor = () => isDark() ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.06)';
const tickColor = () => isDark() ? '#6b7280' : '#64748b';

const md = <?php echo json_encode($stockMovement, 15, 512) ?>;
new Chart(document.getElementById('movChart'), {
    type: 'line',
    data: {
        labels: md.map(d => d.date),
        datasets: [
            { label:'In',  data: md.map(d => d.stock_in),  borderColor:'#10b981', backgroundColor:'rgba(16,185,129,0.08)', tension:0.4, pointRadius:0, fill:true, borderWidth:2 },
            { label:'Out', data: md.map(d => d.stock_out), borderColor:'#ef4444', backgroundColor:'rgba(239,68,68,0.08)',  tension:0.4, pointRadius:0, fill:true, borderWidth:2 }
        ]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { color: gridColor() }, ticks: { color: tickColor(), font: { size:10 }, maxTicksLimit:8 } },
            y: { grid: { color: gridColor() }, ticks: { color: tickColor(), font: { size:10 } } }
        }
    }
});

const cd = <?php echo json_encode($categoryDistribution, 15, 512) ?>;
new Chart(document.getElementById('catChart'), {
    type: 'doughnut',
    data: {
        labels: cd.map(c => c.name),
        datasets: [{ data: cd.map(c => c.value), backgroundColor: ['#06b6d4','#f59e0b','#10b981','#3b82f6','#ef4444'], borderWidth: 0, spacing: 3 }]
    },
    options: {
        responsive: true, maintainAspectRatio: false, cutout: '68%',
        plugins: { legend: { display: false } }
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/traxem_harze/Desktop/SIFAT/Projects/TRAXEM's Inventory/resources/views/dashboard/index.blade.php ENDPATH**/ ?>