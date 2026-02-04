<aside
  class="fixed z-50 lg:z-0 inset-y-0 left-0 w-64 bg-white border-r border-slate-100
         transform transition-transform duration-300 ease-out
         lg:translate-x-0"
  :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
>
  <!-- Header / Brand -->
  <div class="h-16 flex items-center justify-between px-4 border-b border-slate-100">
    <div class="flex items-center gap-2 min-w-0">
      <div class="h-9 w-9 rounded-xl bg-slate-900 text-white flex items-center justify-center font-semibold">
        D
      </div>
      <div class="min-w-0">
        <div class="text-sm font-semibold leading-tight truncate">Dashboard</div>
        <div class="text-xs text-slate-500 truncate">CRM SAHADA</div>
      </div>
    </div>

    <button
      class="lg:hidden p-2 rounded-lg hover:bg-slate-50"
      @click="sidebarOpen = false"
      aria-label="Close sidebar"
      type="button"
    >
      ✕
    </button>
  </div>

  <!-- Menu -->
  <nav class="p-3">
    <div class="text-xs font-semibold text-slate-400 px-3 py-2">MENU</div>

    @php
      $icons = [
        'customer' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/>
          <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 20.25a7.5 7.5 0 0 1 15 0"/>
        </svg>',

        'segment' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h10M4 12h16M4 17h8"/>
        </svg>',

        'history' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v5l3 2"/>
          <path stroke-linecap="round" stroke-linejoin="round" d="M3 12a9 9 0 1 0 3-6.7"/>
          <path stroke-linecap="round" stroke-linejoin="round" d="M3 4v5h5"/>
        </svg>',

        'followup' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/>
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
        </svg>',

        'support' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12a7.5 7.5 0 0 1 15 0v3a2.25 2.25 0 0 1-2.25 2.25h-1.5"/>
          <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 14.25H5.625A2.25 2.25 0 0 1 3.375 12v0A9 9 0 0 1 12 3a9 9 0 0 1 8.625 9v0a2.25 2.25 0 0 1-2.25 2.25H17.25"/>
        </svg>',

        'loyalty' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13"/>
          <path stroke-linecap="round" stroke-linejoin="round" d="M20 12v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-8"/>
          <path stroke-linecap="round" stroke-linejoin="round" d="M22 7H2v5h20V7Z"/>
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 7H7.5a2.5 2.5 0 1 1 0-5C10 2 12 7 12 7Z"/>
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 7h4.5a2.5 2.5 0 1 0 0-5C14 2 12 7 12 7Z"/>
        </svg>',

        'dashboard' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5"/>
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 19h16"/>
          <path stroke-linecap="round" stroke-linejoin="round" d="M8 15v-4"/>
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 15V8"/>
          <path stroke-linecap="round" stroke-linejoin="round" d="M16 15v-6"/>
        </svg>',
      ];

      // Menu list (Dashboard paling atas)
      $links = [
        ['label' => 'Dashboard & Laporan',          'route' => 'dashboard',          'icon' => $icons['dashboard']],

        ['label' => 'Master Data Customer',         'route' => 'customers.index',    'icon' => $icons['customer']],
        ['label' => 'Segmentasi Otomatis',          'route' => 'segments.index',     'icon' => $icons['segment']],
        ['label' => 'Riwayat Interaksi (Customer)', 'route' => 'interactions.index', 'icon' => $icons['history']],
        ['label' => 'Follow-Up & Reminder',         'route' => 'followups.index',    'icon' => $icons['followup']],
        ['label' => 'Komplain & After Sales',       'route' => 'aftersales.index',   'icon' => $icons['support']],
        ['label' => 'Program Loyalty',              'route' => 'loyalty.index',      'icon' => $icons['loyalty']],
      ];
    @endphp

    <div class="space-y-1">
      @foreach ($links as $l)
        @php
          $hasRoute = \Illuminate\Support\Facades\Route::has($l['route']);
          $active = $hasRoute && request()->routeIs($l['route']);
          $href = $hasRoute ? route($l['route']) : '#';
        @endphp

        <a
          href="{{ $href }}"
          class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm min-w-0
                 transition-all duration-200
                 {{ $active ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-50' }}
                 {{ $hasRoute ? '' : 'opacity-60 cursor-not-allowed' }}"
        >
          <span class="shrink-0 {{ $active ? 'text-white' : 'text-slate-500 group-hover:text-slate-900' }}">
            {!! $l['icon'] !!}
          </span>

          <span class="font-medium truncate">{{ $l['label'] }}</span>

          @if($active)
            <span class="ml-auto text-xs bg-white/15 px-2 py-0.5 rounded-lg">Active</span>
          @endif
        </a>
      @endforeach
    </div>
  </nav>

  <!-- Footer user -->
  <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-slate-100 bg-white">
    <div class="flex items-center gap-3">
      <div class="h-9 w-9 rounded-xl bg-slate-100 flex items-center justify-center">🙂</div>
      <div class="min-w-0">
        <div class="text-sm font-semibold truncate">Gani</div>
        <div class="text-xs text-slate-500 truncate">Dev</div>
      </div>
    </div>
  </div>
</aside>
