@extends('layouts.app', [
  'title' => 'Segmentasi Otomatis',
  'pageTitle' => 'Segmentasi Otomatis',
  'pageSubtitle' => 'Filter customer berdasarkan produk, status, total belanja, lama tidak beli, dan keluhan.'
])

@section('content')
<div class="space-y-4">

  {{-- FILTER BAR --}}
  <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
    <form method="GET" class="flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-2 w-full">

        <div class="lg:col-span-2">
          <label class="text-xs text-slate-500">Search</label>
          <input
            type="text"
            name="q"
            value="{{ request('q') }}"
            placeholder="Nama atau WA..."
            class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200"
          />
        </div>

        <div>
          <label class="text-xs text-slate-500">Produk</label>
          <select name="product" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
            <option value="">Semua</option>
            @foreach($products as $p)
              <option value="{{ $p }}" @selected(request('product') === $p)>{{ $p }}</option>
            @endforeach
          </select>
          <div class="mt-1 text-[11px] text-slate-400">Mengacu products_ever</div>
        </div>

        <div>
          <label class="text-xs text-slate-500">Status Customer</label>
          <select name="status" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
            <option value="">Semua</option>
            <option @selected(request('status')==='New')>New</option>
            <option @selected(request('status')==='Active')>Active</option>
            <option @selected(request('status')==='Warm')>Warm</option>
            <option @selected(request('status')==='Cold')>Cold</option>
            <option @selected(request('status')==='Dormant')>Dormant</option>
            <option @selected(request('status')==='Lost')>Lost</option>
            <option value="RO 1" @selected(request('status')==='RO 1')>RO 1</option>
            <option value="RO 2" @selected(request('status')==='RO 2')>RO 2</option>
            <option value="RO 3" @selected(request('status')==='RO 3')>RO 3</option>
          </select>
        </div>

        <div>
          <label class="text-xs text-slate-500">Total Belanja</label>
          <select name="spend" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
            <option value="">Semua</option>
            <option value="High" @selected(request('spend')==='High')>High (≥ 268k)</option>
            <option value="Mid" @selected(request('spend')==='Mid')>Mid (151k–267k)</option>
            <option value="Low" @selected(request('spend')==='Low')>Low (60k–150k)</option>
          </select>
          <div class="mt-1 text-[11px] text-slate-400">Mengacu total_spent</div>
        </div>

        <div>
          <label class="text-xs text-slate-500">Lama Tidak Beli</label>
          <select name="inactive" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
            <option value="">Semua</option>
            <option value="Warm" @selected(request('inactive')==='Warm')>Warm (31–60 hari)</option>
            <option value="Cold" @selected(request('inactive')==='Cold')>Cold (61–150 hari)</option>
            <option value="Dormant" @selected(request('inactive')==='Dormant')>Dormant (&gt; 151 hari)</option>
          </select>
          <div class="mt-1 text-[11px] text-slate-400">last_purchase_at / updated_at</div>
        </div>

        <div class="sm:col-span-2 lg:col-span-2">
          <label class="text-xs text-slate-500">Keluhan / Kebutuhan</label>
          <select name="need" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
            <option value="">Semua</option>
            @foreach($needs as $n)
              <option value="{{ $n }}" @selected(request('need')===$n)>{{ $n }}</option>
            @endforeach
          </select>
          <div class="mt-1 text-[11px] text-slate-400">Mengacu complaint</div>
        </div>

      </div>

      <div class="flex items-center gap-2 justify-end">
        <button class="px-3 py-2 rounded-xl bg-slate-900 text-white text-sm hover:opacity-90 transition">
          Terapkan
        </button>
        <a href="{{ route('segments.index') }}"
           class="px-3 py-2 rounded-xl border border-slate-200 text-sm hover:bg-slate-50 transition">
          Reset
        </a>
      </div>
    </form>
  </div>

  {{-- SUMMARY --}}
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
    <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
      <div class="text-xs text-slate-500">Total hasil filter</div>
      <div class="mt-1 text-2xl font-semibold">{{ number_format((int)($summary['total'] ?? 0)) }}</div>
    </div>
    <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
      <div class="text-xs text-slate-500">Catatan</div>
      <div class="mt-1 text-sm text-slate-600">
        Produk memakai kolom <span class="font-medium">products_ever</span>.
      </div>
    </div>
    <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
      <div class="text-xs text-slate-500">Catatan</div>
      <div class="mt-1 text-sm text-slate-600">
        Total belanja memakai <span class="font-medium">total_spent</span> jika tersedia.
      </div>
    </div>
  </div>

  {{-- TABLE --}}
  <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="text-slate-500">
          <tr class="border-b border-slate-100">
            <th class="text-left py-2">Nama</th>
            <th class="text-left py-2">WA</th>
            <th class="text-left py-2">Alamat</th>
            <th class="text-right py-2">Aksi</th>
          </tr>
        </thead>

        <tbody>
          @forelse($customers as $c)
            <tr class="border-b border-slate-50 hover:bg-slate-50/60">
              <td class="py-3 font-medium whitespace-nowrap">{{ $c->name }}</td>
              <td class="py-3 whitespace-nowrap">{{ $c->whatsapp ?? '-' }}</td>
              <td class="py-3 min-w-[240px]">
                <div class="text-slate-800 truncate">{{ $c->address_full ?? '-' }}</div>
                <div class="text-xs text-slate-500 truncate">
                  {{ $c->district ?? '-' }}, {{ $c->city ?? '-' }}, {{ $c->province ?? '-' }}
                </div>
              </td>
              <td class="py-3 text-right whitespace-nowrap">
                <a
                  href="{{ route('customers.show', $c->id) }}"
                  class="inline-flex items-center px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 transition"
                >
                  Detail
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="py-6 text-center text-slate-500">
                Tidak ada customer untuk filter ini.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-4">
      {{ $customers->links() }}
    </div>
  </div>

</div>
@endsection
