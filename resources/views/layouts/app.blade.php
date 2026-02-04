<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>{{ $title ?? 'Dashboard' }}</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-slate-800 antialiased">
  <div
    x-data="{ sidebarOpen: false }"
    class="min-h-screen"
  >
    <!-- Mobile overlay -->
    <div
      x-show="sidebarOpen"
      x-transition.opacity
      class="fixed inset-0 bg-slate-900/40 z-40 lg:hidden"
      @click="sidebarOpen = false"
      aria-hidden="true"
    ></div>

    <div class="flex">
      @include('layouts.partials.sidebar')

      <div class="flex-1 min-w-0 lg:ml-64">
        @include('layouts.partials.topbar')

        <main class="px-4 sm:px-6 lg:px-8 py-6">
          <!-- Page header -->
          <div class="mb-6">
            <h1 class="text-xl sm:text-2xl font-semibold tracking-tight">
              {{ $pageTitle ?? 'Dashboard' }}
            </h1>
            @isset($pageSubtitle)
              <p class="mt-1 text-sm text-slate-500">{{ $pageSubtitle }}</p>
            @endisset
          </div>

          <!-- Content -->
          <div class="space-y-6">
            @yield('content')
          </div>
        </main>

        <footer class="px-4 sm:px-6 lg:px-8 py-6 text-sm text-slate-500">
          <div class="border-t border-slate-100 pt-4">
            © {{ date('Y') }} Dashboard
          </div>
        </footer>
      </div>
    </div>
  </div>
</body>
</html>
