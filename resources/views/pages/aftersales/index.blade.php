@extends('layouts.app', [
  'title' => 'Komplain & After Sales',
  'pageTitle' => 'Komplain & After Sales',
  'pageSubtitle' => 'Kelola komplain, retur, dan tindak lanjut customer.'
])

@section('content')
@php
  $openCreate = $errors->any();
@endphp

<div x-data="{ openCreate: {{ $openCreate ? 'true' : 'false' }} }" class="space-y-4">

  {{-- STATS --}}
  <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
    <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
      <div class="text-sm text-slate-500">Open Cases</div>
      <div class="mt-1 text-2xl font-semibold tracking-tight">{{ (int)($stats['open'] ?? 0) }}</div>
      <div class="mt-2 text-xs text-slate-500">Butuh tindakan: status open</div>
    </div>

    <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
      <div class="text-sm text-slate-500">In Progress</div>
      <div class="mt-1 text-2xl font-semibold tracking-tight">{{ (int)($stats['proses'] ?? 0) }}</div>
      <div class="mt-2 text-xs text-slate-500">Sedang diproses</div>
    </div>

    <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
      <div class="text-sm text-slate-500">Resolved</div>
      <div class="mt-1 text-2xl font-semibold tracking-tight">{{ (int)($stats['selesai_7d'] ?? 0) }}</div>
      <div class="mt-2 text-xs text-slate-500">7 hari terakhir</div>
    </div>
  </div>

  {{-- TABLE --}}
  <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div>
        <div class="text-sm text-slate-500">Cases</div>
        <div class="font-semibold">Daftar Komplain</div>
      </div>

      <div class="flex items-center gap-2">
        <button
          type="button"
          @click="openCreate = true"
          class="px-3 py-2 rounded-xl bg-slate-900 text-white text-sm hover:opacity-90 transition"
        >
          Tambah Kasus
        </button>
      </div>
    </div>

    @if(session('success'))
      <div class="mt-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
        {{ session('success') }}
      </div>
    @endif

    {{-- FILTER --}}
    <form method="GET" class="mt-4 flex flex-col lg:flex-row lg:items-end gap-2">
      <div class="flex-1">
        <label class="text-xs text-slate-500">Search</label>
        <input
          type="text"
          name="q"
          value="{{ request('q') }}"
          placeholder="Cari case id, customer, produk, judul..."
          class="mt-1 w-full sm:w-80 rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200"
        />
      </div>

      <div>
        <label class="text-xs text-slate-500">Status</label>
        <select name="status" class="mt-1 rounded-xl border border-slate-200 px-3 py-2 text-sm">
          <option value="">Semua</option>
          <option value="open" @selected(request('status')==='open')>Open</option>
          <option value="proses" @selected(request('status')==='proses')>Proses</option>
          <option value="selesai" @selected(request('status')==='selesai')>Selesai</option>
        </select>
      </div>

      <div>
        <label class="text-xs text-slate-500">Kategori</label>
        <select name="category" class="mt-1 rounded-xl border border-slate-200 px-3 py-2 text-sm">
          <option value="">Semua</option>
          @foreach($categories as $cat)
            <option value="{{ $cat }}" @selected(request('category')===$cat)>{{ $cat }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="text-xs text-slate-500">Tingkat</label>
        <select name="severity" class="mt-1 rounded-xl border border-slate-200 px-3 py-2 text-sm">
          <option value="">Semua</option>
          @foreach($severities as $sev)
            <option value="{{ $sev }}" @selected(request('severity')===$sev)>{{ ucfirst($sev) }}</option>
          @endforeach
        </select>
      </div>

      <div class="flex items-center gap-2">
        <button class="mt-5 px-3 py-2 rounded-xl bg-slate-900 text-white text-sm hover:opacity-90 transition">
          Filter
        </button>
        <a href="{{ route('aftersales.index') }}"
           class="mt-5 px-3 py-2 rounded-xl border border-slate-200 text-sm hover:bg-slate-50 transition">
          Reset
        </a>
      </div>
    </form>

    <div class="mt-4 overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="text-slate-500">
          <tr class="border-b border-slate-100">
            <th class="text-left py-2">Case ID</th>
            <th class="text-left py-2">Customer</th>
            <th class="text-left py-2">Kategori</th>
            <th class="text-left py-2">Tingkat</th>
            <th class="text-left py-2">Status</th>
            <th class="text-right py-2">Aksi</th>
          </tr>
        </thead>

        <tbody>
          @forelse($complaints as $r)
            @php
              $statusClass = match($r->status) {
                'selesai' => 'bg-emerald-50 text-emerald-700',
                'proses' => 'bg-amber-50 text-amber-700',
                default => 'bg-rose-50 text-rose-700',
              };

              $sevClass = match($r->severity) {
                'berat' => 'bg-rose-50 text-rose-700',
                'sedang' => 'bg-amber-50 text-amber-700',
                default => 'bg-slate-100 text-slate-700',
              };
            @endphp

            <tr class="border-b border-slate-50 hover:bg-slate-50/60">
              <td class="py-3 font-medium">{{ $r->case_id }}</td>

              <td class="py-3">
                <div class="font-medium">{{ $r->customer?->name ?? '-' }}</div>
                <div class="text-xs text-slate-500">{{ $r->customer?->whatsapp ?? '-' }}</div>
              </td>

              <td class="py-3">
                <span class="text-xs px-2 py-1 rounded-lg bg-slate-100 text-slate-700">
                  {{ $r->category }}
                </span>
                @if($r->product)
                  <div class="text-xs text-slate-500 mt-1">Produk: <span class="font-medium">{{ $r->product }}</span></div>
                @endif
              </td>

              <td class="py-3">
                <span class="text-xs px-2 py-1 rounded-lg {{ $sevClass }}">
                  {{ ucfirst($r->severity) }}
                </span>
              </td>

              <td class="py-3">
                <span class="text-xs px-2 py-1 rounded-lg {{ $statusClass }}">
                  {{ strtoupper($r->status) }}
                </span>
              </td>

              <td class="py-3 text-right whitespace-nowrap">
                <form method="POST" action="{{ route('aftersales.status', $r) }}" class="inline-flex items-center gap-2">
                  @csrf
                  @method('PATCH')

                  <select name="status" class="rounded-xl border border-slate-200 px-2 py-2 text-sm">
                    <option value="open" @selected($r->status==='open')>Open</option>
                    <option value="proses" @selected($r->status==='proses')>Proses</option>
                    <option value="selesai" @selected($r->status==='selesai')>Selesai</option>
                  </select>

                  <button class="px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 transition">
                    Update
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="py-6 text-center text-slate-500">
                Belum ada kasus komplain.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-4">
      {{ $complaints->links() }}
    </div>
  </div>

  {{-- MODAL CREATE --}}
  <div x-show="openCreate" x-transition.opacity class="fixed inset-0 z-50 flex items-end sm:items-center justify-center" style="display:none;">
    <div class="absolute inset-0 bg-black/40" @click="openCreate=false"></div>

    <div x-transition class="relative w-full sm:max-w-3xl bg-white rounded-t-3xl sm:rounded-3xl shadow-xl border border-slate-100 max-h-[88vh] overflow-auto">
      <div class="p-4 sm:p-5 border-b border-slate-100 flex items-start justify-between gap-3">
        <div class="min-w-0">
          <div class="text-sm text-slate-500">Tambah Kasus</div>
          <div class="text-lg font-semibold truncate">Komplain Customer</div>
        </div>
        <button type="button" class="shrink-0 p-2 rounded-xl hover:bg-slate-50 transition" @click="openCreate=false" aria-label="Close">✕</button>
      </div>

      <form method="POST" action="{{ route('aftersales.store') }}" class="p-4 sm:p-5 space-y-4">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div class="sm:col-span-2">
            <label class="text-xs text-slate-500">Customer</label>
            <select name="customer_id" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" required>
              <option value="">Pilih customer</option>
              @foreach($customers as $c)
                <option value="{{ $c->id }}" @selected(old('customer_id')==$c->id)>
                  {{ $c->name }} {{ $c->whatsapp ? ' - ' . $c->whatsapp : '' }}
                </option>
              @endforeach
            </select>
          </div>

          <div>
            <label class="text-xs text-slate-500">Kategori</label>
            <select name="category" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" required>
              @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected(old('category')===$cat)>{{ $cat }}</option>
              @endforeach
            </select>
          </div>

          <div>
            <label class="text-xs text-slate-500">Tingkat</label>
            <select name="severity" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" required>
              @foreach($severities as $sev)
                <option value="{{ $sev }}" @selected(old('severity')===$sev)>{{ ucfirst($sev) }}</option>
              @endforeach
            </select>
          </div>

          <div>
            <label class="text-xs text-slate-500">Status</label>
            <select name="status" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" required>
              <option value="open" @selected(old('status')==='open')>Open</option>
              <option value="proses" @selected(old('status')==='proses')>Proses</option>
              <option value="selesai" @selected(old('status')==='selesai')>Selesai</option>
            </select>
          </div>

          <div>
            <label class="text-xs text-slate-500">Produk (opsional)</label>
            <input name="product" value="{{ old('product') }}" placeholder="contoh: Gamamilk"
              class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" />
          </div>

          <div class="sm:col-span-2">
            <label class="text-xs text-slate-500">Judul singkat (opsional)</label>
            <input name="title" value="{{ old('title') }}" placeholder="contoh: Paket rusak, salah produk"
              class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" />
          </div>

          <div class="sm:col-span-2">
            <label class="text-xs text-slate-500">Deskripsi komplain</label>
            <textarea name="description" rows="3"
              class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"
              placeholder="detail kejadian, kronologi, bukti, dsb">{{ old('description') }}</textarea>
          </div>

          <div>
            <label class="text-xs text-slate-500">CS yang menangani (opsional)</label>
            <input name="handled_by" value="{{ old('handled_by') }}" placeholder="contoh: CS Aulia"
              class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" />
          </div>

          <div class="sm:col-span-2">
            <label class="text-xs text-slate-500">Analisis data (internal)</label>
            <textarea name="analysis" rows="2"
              class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"
              placeholder="contoh: sering terjadi di kurir X, packaging perlu diperbaiki">{{ old('analysis') }}</textarea>
          </div>
        </div>

        <div class="sticky bottom-0 bg-white pt-2 pb-1">
          <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-4">
            <button type="button" @click="openCreate=false"
              class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 transition text-sm">
              Batal
            </button>

            <button type="submit"
              class="px-4 py-2 rounded-xl bg-slate-900 text-white hover:opacity-90 transition text-sm">
              Simpan
            </button>
          </div>
        </div>

      </form>
    </div>
  </div>

</div>
@endsection
