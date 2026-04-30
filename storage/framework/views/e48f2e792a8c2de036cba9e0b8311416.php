<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<title><?php echo e(config('app.name', 'Warehouse IMS')); ?> — <?php echo $__env->yieldContent('title', 'Dashboard'); ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<style>
/* ── Theme Variables ── */
body.dark {
  --bg:#030712;--surface:#111827;--sidebar:#0f172a;--border:#1f2937;
  --input:#1f2937;--hover:rgba(255,255,255,0.05);--active:rgba(6,182,212,0.12);
  --text:#f9fafb;--text2:#9ca3af;--text3:#6b7280;--accent:#22d3ee;--thead:#1f2937;
}
body.light {
  --bg:#f1f5f9;--surface:#ffffff;--sidebar:#1e293b;--border:#e2e8f0;
  --input:#f8fafc;--hover:rgba(0,0,0,0.04);--active:rgba(6,182,212,0.12);
  --text:#0f172a;--text2:#475569;--text3:#64748b;--accent:#0891b2;--thead:#f8fafc;
}

/* ── Base ── */
*{box-sizing:border-box;margin:0;padding:0}
body{background:var(--bg);color:var(--text);font-family:'Inter',sans-serif;transition:background .2s,color .2s}
::-webkit-scrollbar{width:5px;height:5px}
::-webkit-scrollbar-track{background:transparent}
::-webkit-scrollbar-thumb{background:var(--border);border-radius:99px}

/* ── Light mode Tailwind overrides ── */
body.light .bg-gray-950{background:var(--bg)!important}
body.light .bg-gray-900{background:var(--surface)!important}
body.light .bg-gray-800{background:#f1f5f9!important}
body.light .bg-gray-800\/40{background:rgba(0,0,0,0.03)!important}
body.light .bg-gray-700{background:#e2e8f0!important}
body.light .border-gray-800{border-color:var(--border)!important}
body.light .border-gray-700{border-color:#cbd5e1!important}
body.light .text-gray-100,.light .text-gray-200{color:var(--text)!important}
body.light .text-gray-300{color:#334155!important}
body.light .text-gray-400{color:var(--text2)!important}
body.light .text-gray-500{color:var(--text3)!important}
body.light .text-gray-600{color:#94a3b8!important}
body.light .divide-gray-800>*{border-color:var(--border)!important}
body.light input:not([type=submit]):not([type=button]),
body.light select,
body.light textarea{
  background:var(--input)!important;
  color:var(--text)!important;
  border-color:var(--border)!important;
}
body.light input::placeholder,
body.light textarea::placeholder{color:var(--text3)!important}
body.light .bg-transparent{background:transparent!important}
body.light .hover\:bg-gray-700:hover{background:#e2e8f0!important}
body.light .hover\:bg-gray-600:hover{background:#cbd5e1!important}
body.light .hover\:bg-gray-800:hover{background:#f1f5f9!important}

/* ── Sidebar ── */
#sidebar{width:240px;min-width:240px;background:var(--sidebar);border-right:1px solid rgba(255,255,255,0.07);
  transition:width .25s ease,min-width .25s ease;overflow:hidden;flex-shrink:0;display:flex;flex-direction:column}
#sidebar.collapsed{width:60px;min-width:60px}
#sidebar.collapsed .hide{display:none!important}
#sidebar.collapsed .nav-item{justify-content:center;padding:10px}

/* ── Nav ── */
.nav-item{display:flex;align-items:center;gap:10px;padding:8px 12px;border-radius:8px;font-size:13.5px;
  color:rgba(255,255,255,0.5);text-decoration:none;transition:all .15s;margin-bottom:2px;white-space:nowrap}
.nav-item:hover{background:rgba(255,255,255,0.08);color:rgba(255,255,255,0.9)}
.nav-item.active{background:rgba(6,182,212,0.15);color:#22d3ee;font-weight:500}
.nav-section{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.09em;
  color:rgba(255,255,255,0.2);padding:4px 12px;margin-top:14px;margin-bottom:3px}

/* ── Cards ── */
.card,.stat-card,.table-wrap{background:var(--surface);border:1px solid var(--border);border-radius:.75rem;overflow:hidden;transition:background .2s,border-color .2s}
.stat-card{padding:20px;overflow:visible}
.card-header{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-bottom:1px solid var(--border)}
.card-title{font-size:13px;font-weight:600;color:var(--text)}

/* ── Tables ── */
table{width:100%;border-collapse:collapse}
thead{background:var(--thead)}
thead th{text-align:left;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--text3);padding:11px 16px;white-space:nowrap}
tbody tr{border-bottom:1px solid var(--border);transition:background .12s}
tbody tr:last-child{border-bottom:none}
tbody tr:hover{background:var(--hover)}
tbody td{padding:11px 16px;font-size:13.5px;color:var(--text)}

/* ── Forms ── */
.form-label{display:block;font-size:11px;font-weight:600;color:var(--text2);margin-bottom:5px;text-transform:uppercase;letter-spacing:.05em}
.form-input,.form-select,.form-textarea{
  background:var(--input);border:1px solid var(--border);border-radius:.5rem;
  padding:9px 12px;font-size:13.5px;color:var(--text);outline:none;
  transition:border-color .15s,background .2s,box-shadow .15s;width:100%
}
.form-textarea{resize:vertical}
.form-input:focus,.form-select:focus,.form-textarea:focus{border-color:#06b6d4;box-shadow:0 0 0 3px rgba(6,182,212,0.1)}
.form-input::placeholder,.form-textarea::placeholder{color:var(--text3)}

/* ── Buttons ── */
.btn{display:inline-flex;align-items:center;gap:6px;font-weight:600;border-radius:.5rem;transition:all .15s;cursor:pointer;border:none;text-decoration:none;white-space:nowrap}
.btn-primary{background:#06b6d4;color:#000}.btn-primary:hover{background:#22d3ee;transform:translateY(-1px)}
.btn-secondary{background:var(--input);color:var(--text);border:1px solid var(--border)}.btn-secondary:hover{background:var(--hover)}
.btn-danger{background:rgba(239,68,68,.12);color:#f87171;border:1px solid rgba(239,68,68,.25)}.btn-danger:hover{background:rgba(239,68,68,.22)}
.btn-success{background:rgba(16,185,129,.12);color:#34d399;border:1px solid rgba(16,185,129,.25)}.btn-success:hover{background:rgba(16,185,129,.22)}
.btn-warning{background:rgba(245,158,11,.12);color:#fbbf24;border:1px solid rgba(245,158,11,.25)}.btn-warning:hover{background:rgba(245,158,11,.22)}
.btn-sm{font-size:12px;padding:5px 11px}.btn-md{font-size:13px;padding:8px 16px}.btn-lg{font-size:14px;padding:10px 22px}

/* ── Badges ── */
.badge{display:inline-flex;align-items:center;padding:2px 8px;border-radius:4px;font-size:11px;font-weight:600;white-space:nowrap}
.badge-success{background:rgba(16,185,129,.12);color:#34d399}
.badge-danger{background:rgba(239,68,68,.12);color:#f87171}
.badge-warning{background:rgba(245,158,11,.12);color:#fbbf24}
.badge-info{background:rgba(6,182,212,.12);color:#22d3ee}
.badge-purple{background:rgba(139,92,246,.12);color:#a78bfa}
.badge-gray{background:rgba(107,114,128,.12);color:var(--text2)}

/* ── Pagination ── */
.pagination{display:flex;gap:3px;align-items:center;list-style:none;padding:0;margin:0}
.page-link{padding:5px 10px;font-size:12px;border-radius:6px;border:1px solid var(--border);background:var(--input);color:var(--text2);text-decoration:none;display:inline-flex;align-items:center;transition:all .15s}
.page-link:hover{background:var(--hover);color:var(--text)}
.page-item.active .page-link,.active .page-link{background:#06b6d4;border-color:#06b6d4;color:#000;font-weight:600}
.page-item.disabled .page-link{opacity:.35;cursor:not-allowed;pointer-events:none}

/* ── Topbar ── */
#topbar{background:var(--sidebar);border-bottom:1px solid rgba(255,255,255,0.07);transition:background .2s;flex-shrink:0}
body.light #topbar{background:#ffffff;border-bottom:1px solid var(--border)}
body.light #topbar h1{color:#0f172a!important}
body.light #topbar button span{color:#475569!important}
</style>
<?php echo $__env->yieldPushContent('head'); ?>
</head>
<body class="dark">
<div class="flex h-screen overflow-hidden">

  <!-- Sidebar -->
  <aside id="sidebar">
    <!-- Brand -->
    <div class="flex items-center gap-3 px-4 py-4 flex-shrink-0" style="border-bottom:1px solid rgba(255,255,255,0.07)">
      <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-sky-500 to-violet-600 flex items-center justify-center text-base flex-shrink-0 shadow-lg">🏭</div>
      <div class="hide min-w-0">
        <div class="text-sm font-bold text-white truncate">TRAXEM's INVENTORY</div>
        <div class="text-[10px] font-mono uppercase tracking-widest" style="color:rgba(255,255,255,0.3)">Stock Management</div>
      </div>
    </div>

    <!-- Nav -->
    <nav class="flex-1 overflow-y-auto py-3 px-2">
      <div class="nav-section hide">Core</div>
      <a href="<?php echo e(route('dashboard')); ?>"        class="nav-item <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>"><span class="text-base flex-shrink-0">▦</span><span class="hide">Dashboard</span></a>
      <a href="<?php echo e(route('products.index')); ?>"   class="nav-item <?php echo e(request()->routeIs('products*') ? 'active' : ''); ?>"><span class="text-base flex-shrink-0">📦</span><span class="hide">Products</span></a>
      <a href="<?php echo e(route('categories.index')); ?>" class="nav-item <?php echo e(request()->routeIs('categories*') ? 'active' : ''); ?>"><span class="text-base flex-shrink-0">🗂</span><span class="hide">Categories</span></a>

      <div class="nav-section hide">Inventory</div>
      <a href="<?php echo e(route('stock.index')); ?>"  class="nav-item <?php echo e(request()->routeIs('stock*') ? 'active' : ''); ?>"><span class="text-base flex-shrink-0">📊</span><span class="hide">Stock Movements</span></a>
      <a href="<?php echo e(route('alerts.index')); ?>" class="nav-item <?php echo e(request()->routeIs('alerts*') ? 'active' : ''); ?>">
        <span class="text-base flex-shrink-0">🔔</span>
        <span class="hide flex-1">Alerts</span>
        <?php if(($unreadAlerts??0)>0): ?><span class="hide text-[10px] font-bold px-1.5 py-0.5 rounded-full bg-red-500/20 text-red-400"><?php echo e($unreadAlerts); ?></span><?php endif; ?>
      </a>

      <div class="nav-section hide">Procurement</div>
      <a href="<?php echo e(route('suppliers.index')); ?>" class="nav-item <?php echo e(request()->routeIs('suppliers*') ? 'active' : ''); ?>"><span class="text-base flex-shrink-0">🤝</span><span class="hide">Suppliers</span></a>
      <a href="<?php echo e(route('orders.index')); ?>"    class="nav-item <?php echo e(request()->routeIs('orders*') ? 'active' : ''); ?>">
        <span class="text-base flex-shrink-0">🛒</span>
        <span class="hide flex-1">Purchase Orders</span>
        <?php if(($pendingOrders??0)>0): ?><span class="hide text-[10px] font-bold px-1.5 py-0.5 rounded-full bg-amber-500/20 text-amber-400"><?php echo e($pendingOrders); ?></span><?php endif; ?>
      </a>

      <div class="nav-section hide">Reports</div>
      <a href="<?php echo e(route('reports.valuation')); ?>" class="nav-item <?php echo e(request()->routeIs('reports.valuation') ? 'active' : ''); ?>"><span class="text-base flex-shrink-0">📈</span><span class="hide">Valuation</span></a>
      <a href="<?php echo e(route('reports.movement')); ?>"  class="nav-item <?php echo e(request()->routeIs('reports.movement') ? 'active' : ''); ?>"><span class="text-base flex-shrink-0">↔</span><span class="hide">Movement</span></a>
      <a href="<?php echo e(route('reports.suppliers')); ?>" class="nav-item <?php echo e(request()->routeIs('reports.suppliers') ? 'active' : ''); ?>"><span class="text-base flex-shrink-0">📋</span><span class="hide">Suppliers</span></a>

      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('users.view')): ?>
      <div class="nav-section hide">Admin</div>
      <a href="<?php echo e(route('users.index')); ?>" class="nav-item <?php echo e(request()->routeIs('users*') ? 'active' : ''); ?>"><span class="text-base flex-shrink-0">👥</span><span class="hide">Users & Roles</span></a>
      <?php endif; ?>
    </nav>

    <!-- User -->
    <div class="flex items-center gap-3 px-3 py-3 flex-shrink-0" style="border-top:1px solid rgba(255,255,255,0.07)">
      <div class="w-8 h-8 rounded-full bg-gradient-to-br from-violet-600 to-sky-500 flex items-center justify-center text-xs font-bold text-white flex-shrink-0">
        <?php echo e(strtoupper(substr(auth()->user()->name??'U',0,2))); ?>

      </div>
      <div class="hide flex-1 min-w-0">
        <div class="text-xs font-semibold text-white truncate"><?php echo e(auth()->user()->name); ?></div>
        <div class="text-[10px]" style="color:rgba(255,255,255,0.3)"><?php echo e(auth()->user()->getRoleNames()->first()??'User'); ?></div>
      </div>
      <form method="POST" action="<?php echo e(route('logout')); ?>" class="hide">
        <?php echo csrf_field(); ?>
        <button type="submit" class="text-sm transition-colors" style="color:rgba(255,255,255,0.3)"
          onmouseover="this.style.color='#f87171'" onmouseout="this.style.color='rgba(255,255,255,0.3)'" title="Logout">⏻</button>
      </form>
    </div>
  </aside>

  <!-- Right side -->
  <div class="flex-1 flex flex-col overflow-hidden">

    <!-- Topbar -->
    <header id="topbar" class="h-14 flex items-center px-4 gap-3">
      <button onclick="toggleSidebar()" title="Toggle Sidebar"
        class="w-8 h-8 rounded-lg flex items-center justify-center transition-all cursor-pointer"
        style="color:rgba(255,255,255,0.5)"
        onmouseover="this.style.background='rgba(255,255,255,0.1)'"
        onmouseout="this.style.background='transparent'">
        <span class="text-lg">☰</span>
      </button>

      <h1 class="text-sm font-bold tracking-tight" style="color:var(--text)"><?php echo $__env->yieldContent('title','Dashboard'); ?></h1>

      <div class="ml-auto flex items-center gap-2">
        <?php echo $__env->yieldContent('topbar-actions'); ?>
        <?php echo $__env->yieldContent('header-actions'); ?>

        <!-- Theme toggle -->
        <button onclick="toggleTheme()" title="Toggle Theme"
          class="w-9 h-9 rounded-lg flex items-center justify-center transition-all cursor-pointer"
          style="border:1px solid rgba(255,255,255,0.1);background:rgba(255,255,255,0.05)"
          onmouseover="this.style.background='rgba(255,255,255,0.12)'"
          onmouseout="this.style.background='rgba(255,255,255,0.05)'">
          <span id="theme-icon" class="text-base">🌙</span>
        </button>
      </div>
    </header>

    <!-- Flash messages -->
    <?php if(session('success')): ?>
    <div data-flash class="mx-6 mt-4 px-4 py-3 rounded-lg text-sm flex items-center gap-2 cursor-pointer"
      style="background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.3);color:#34d399" onclick="this.remove()">
      ✓ <?php echo e(session('success')); ?>

    </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
    <div data-flash class="mx-6 mt-4 px-4 py-3 rounded-lg text-sm flex items-center gap-2 cursor-pointer"
      style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);color:#f87171" onclick="this.remove()">
      ✗ <?php echo e(session('error')); ?>

    </div>
    <?php endif; ?>

    <main class="flex-1 overflow-y-auto p-6" style="background:var(--bg)"><?php echo $__env->yieldContent('content'); ?></main>
  </div>
</div>

<script>
document.querySelectorAll('[data-flash]').forEach(el=>{
  setTimeout(()=>{el.style.transition='opacity .5s';el.style.opacity='0'},4000);
  setTimeout(()=>el.remove(),4600);
});

function toggleSidebar(){
  const s=document.getElementById('sidebar');
  const c=s.classList.toggle('collapsed');
  localStorage.setItem('sb',c?'1':'0');
}
if(localStorage.getItem('sb')==='1') document.getElementById('sidebar').classList.add('collapsed');

function applyTheme(theme){
  document.body.className=theme;
  document.getElementById('theme-icon').textContent=theme==='dark'?'🌙':'☀️';
}
function toggleTheme(){
  const t=document.body.classList.contains('dark')?'light':'dark';
  localStorage.setItem('theme',t);
  applyTheme(t);
}
applyTheme(localStorage.getItem('theme')||'dark');
</script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH /Users/traxem_harze/Desktop/SIFAT/Projects/TRAXEM's Inventory/resources/views/layouts/app.blade.php ENDPATH**/ ?>