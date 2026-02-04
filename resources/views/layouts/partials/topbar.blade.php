<header class="sticky top-0 z-30 bg-white/80 backdrop-blur border-b border-slate-100">
  <div class="h-16 px-4 sm:px-6 lg:px-8 flex items-center gap-3">
    <button
      class="lg:hidden p-2 rounded-xl hover:bg-slate-50"
      @click="sidebarOpen = true"
      aria-label="Open sidebar"
    >
      ☰
    </button>

    <div class="flex-1">
      <div class="text-sm text-slate-500">Selamat datang</div>
      <div class="font-semibold leading-tight">Panel Admin</div>
    </div>

    <div class="flex items-center gap-2">
      <button class="p-2 rounded-xl hover:bg-slate-50" aria-label="Notifications">🔔</button>
      <button class="p-2 rounded-xl hover:bg-slate-50" aria-label="Help">❓</button>
      <div class="h-9 w-9 rounded-xl bg-slate-900 text-white flex items-center justify-center font-semibold">
        TA
      </div>
    </div>
  </div>
</header>
