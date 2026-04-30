@php
$active = request()->routeIs($route . '*');
$badge  = $badge ?? 0;
$badgeWarn = $badgeWarn ?? false;
@endphp
<a href="{{ route($route) }}"
   class="nav-item flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm transition-all mb-0.5
          {{ $active ? 'bg-cyan-500/10 text-cyan-400' : 'text-gray-400 hover:text-gray-200 hover:bg-gray-800' }}">
  <span class="w-5 text-center text-base leading-none flex-shrink-0">{{ $icon }}</span>
  <span class="nav-label flex-1 whitespace-nowrap overflow-hidden">{{ $label }}</span>
  @if($badge > 0)
  <span class="nav-badge text-[10px] font-bold px-1.5 py-0.5 rounded-full flex-shrink-0 {{ $badgeWarn ? 'bg-amber-500/20 text-amber-400' : 'bg-red-500/20 text-red-400' }}">{{ $badge }}</span>
  @endif
</a>