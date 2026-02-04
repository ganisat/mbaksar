@extends('layouts.app', [
  'title' => 'Master Data Customer',
  'pageTitle' => 'Master Data Customer',
  'pageSubtitle' => 'Kelola data customer, filter alamat, dan lihat status RO.'
])

@section('content')
@php
  // Fallback supaya tidak error kalau controller belum kirim data
  $customers = $customers ?? collect([
    (object)[
      'id'=>1,'name'=>'Sahada Laku Utama','whatsapp'=>'0812xxxxxxx',
      'address_full'=>'Jl. Contoh No. 12','district'=>'Kec. Example','city'=>'Kab. Sample','province'=>'Jawa Barat',
      'customer_status'=>'Active','ro_status_label'=>'RO 1 Active','clv'=>1200000,'first_channel'=>'Meta','ro'=>1
    ],
    (object)[
      'id'=>2,'name'=>'Customer Baru','whatsapp'=>'0821xxxxxxx',
      'address_full'=>'Jl. Test No. 7','district'=>'Kec. Alpha','city'=>'Kota Beta','province'=>'DKI Jakarta',
      'customer_status'=>'New','ro_status_label'=>'RO 0 New','clv'=>0,'first_channel'=>'-','ro'=>0
    ],
  ]);

  $filter = $filter ?? [
    'provinces' => collect([]),
    'cities' => collect([]),
    'districts' => collect([]),
  ];
@endphp

{{-- auto buka modal kalau validasi error --}}
<div x-data="{ openCreate: {{ $errors->any() ? 'true' : 'false' }} }" class="space-y-4">

  {{-- HEADER --}}
  <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
    <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
      <div>
        <div class="font-semibold">Daftar Customer</div>
        <div class="text-sm text-slate-500">Cari, filter wilayah, dan lihat status RO customer.</div>
      </div>

      {{-- SEARCH & FILTER --}}
      <form method="GET" class="flex flex-wrap items-center gap-2">
        <input
          type="text"
          name="q"
          value="{{ request('q') }}"
          placeholder="Cari nama atau WA..."
          class="w-44 sm:w-64 rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200"
        />

        <select name="province" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
          <option value="">Provinsi</option>
          @foreach(($filter['provinces'] ?? collect([])) as $p)
            <option value="{{ $p }}" @selected(request('province') == $p)>{{ $p }}</option>
          @endforeach
        </select>

        <select name="city" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
          <option value="">Kabupaten atau Kota</option>
          @foreach(($filter['cities'] ?? collect([])) as $c)
            <option value="{{ $c }}" @selected(request('city') == $c)>{{ $c }}</option>
          @endforeach
        </select>

        <select name="district" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
          <option value="">Kecamatan</option>
          @foreach(($filter['districts'] ?? collect([])) as $d)
            <option value="{{ $d }}" @selected(request('district') == $d)>{{ $d }}</option>
          @endforeach
        </select>

        <button class="px-3 py-2 rounded-xl bg-slate-900 text-white text-sm hover:opacity-90 transition">
          Filter
        </button>

        <a href="{{ route('customers.index') }}"
           class="px-3 py-2 rounded-xl border border-slate-200 text-sm hover:bg-slate-50 transition">
          Reset
        </a>

        {{-- CREATE BUTTON --}}
        <button
          type="button"
          @click="openCreate = true"
          class="px-3 py-2 rounded-xl bg-slate-900 text-white text-sm hover:opacity-90 transition"
        >
          Tambah Customer
        </button>
      </form>
    </div>

    {{-- SUCCESS MESSAGE (optional tapi enak) --}}
    @if(session('success'))
      <div class="mt-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
        {{ session('success') }}
      </div>
    @endif
  </div>

  {{-- TABLE --}}
  <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="text-slate-500">
          <tr class="border-b border-slate-100">
            <th class="text-left py-2">Nama</th>
            <th class="text-left py-2">WA</th>
            <th class="text-left py-2">Wilayah</th>
            <th class="text-left py-2">Status</th>
            <th class="text-right py-2">Aksi</th>
          </tr>
        </thead>

        <tbody>
          @forelse($customers as $c)
            @php
              $status = $c->customer_status ?? 'New';
              $badge = match($status) {
                'Active' => 'bg-emerald-50 text-emerald-700',
                'Warm' => 'bg-amber-50 text-amber-700',
                'Cold' => 'bg-sky-50 text-sky-700',
                'Dormant' => 'bg-rose-50 text-rose-700',
                'Lost' => 'bg-rose-50 text-rose-700',
                default => 'bg-slate-100 text-slate-700',
              };
            @endphp

            <tr class="border-b border-slate-50 hover:bg-slate-50/60">
              <td class="py-3 font-medium whitespace-nowrap">{{ $c->name }}</td>

              <td class="py-3 whitespace-nowrap">
                <div class="font-medium">{{ $c->whatsapp ?? '-' }}</div>
                <div class="text-xs text-slate-500">
                  Channel pertama:
                  <span class="font-medium">{{ $c->first_channel ?? '-' }}</span>
                </div>
              </td>

              <td class="py-3 min-w-[220px]">
                <div class="text-slate-800 truncate">{{ $c->address_full ?? '-' }}</div>
                <div class="text-xs text-slate-500 truncate">
                  {{ $c->district ?? '-' }}, {{ $c->city ?? '-' }}, {{ $c->province ?? '-' }}
                </div>
              </td>

              <td class="py-3 whitespace-nowrap">
                <div class="inline-flex items-center gap-2 flex-wrap">
                  <span class="text-xs px-2 py-1 rounded-lg {{ $badge }}">
                    {{ $status }}
                  </span>

                  <span class="text-xs px-2 py-1 rounded-lg bg-slate-100 text-slate-700">
                    {{ $c->ro_status_label ?? ('RO ' . ($c->ro ?? 0) . ' ' . $status) }}
                  </span>
                </div>

                <div class="mt-1 text-xs text-slate-500">
                  RO: <span class="font-medium">{{ $c->ro ?? 0 }}</span>
                  · CLV: <span class="font-medium">Rp {{ number_format((int)($c->clv ?? 0), 0, ',', '.') }}</span>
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
              <td colspan="5" class="py-6 text-center text-slate-500">
                Tidak ada data customer.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- PAGINATION (aman kalau belum paginate) --}}
    @if(method_exists($customers, 'links'))
      <div class="mt-4">{{ $customers->links() }}</div>
    @endif
  </div>

  {{-- MODAL CREATE CUSTOMER (FULL UI) --}}
  <div
    x-show="openCreate"
    x-transition.opacity
    class="fixed inset-0 z-50 flex items-end sm:items-center justify-center"
    style="display:none;"
  >
    <div class="absolute inset-0 bg-black/40" @click="openCreate=false"></div>

    <div
      x-transition
      class="relative w-full sm:max-w-3xl bg-white rounded-t-3xl sm:rounded-3xl shadow-xl border border-slate-100
             max-h-[88vh] overflow-auto"
      @keydown.escape.window="openCreate=false"
    >
      <div class="p-4 sm:p-5 border-b border-slate-100 flex items-start justify-between gap-3">
        <div class="min-w-0">
          <div class="text-sm text-slate-500">Tambah Customer</div>
          <div class="text-lg font-semibold truncate">Form Data Customer</div>
        </div>

        <button
          type="button"
          class="shrink-0 p-2 rounded-xl hover:bg-slate-50 transition"
          @click="openCreate=false"
          aria-label="Close"
        >
          ✕
        </button>
      </div>

      {{-- INI YANG DIUBAH: FORM POST KE DB --}}
      <form method="POST" action="{{ route('customers.store') }}" class="p-4 sm:p-5 space-y-5">
        @csrf

        @if($errors->any())
          <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            Ada data yang belum valid. Cek input yang merah.
          </div>
        @endif

        {{-- DATA CUSTOMER --}}
        <div class="rounded-2xl border border-slate-100 p-4">
          <div>
            <div class="text-xs text-slate-500">Section</div>
            <div class="font-semibold">Data Customer</div>
          </div>

          <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="text-xs text-slate-500">Nama</label>
              <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Nama customer"
                class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200 @error('name') border-rose-300 ring-rose-200 @enderror"
                required
              />
              @error('name') <div class="text-xs text-rose-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
              <label class="text-xs text-slate-500">No WhatsApp utama</label>
              <input
                type="text"
                name="whatsapp"
                value="{{ old('whatsapp') }}"
                placeholder="08xxxxxxxxxx"
                class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200 @error('whatsapp') border-rose-300 ring-rose-200 @enderror"
              />
              @error('whatsapp') <div class="text-xs text-rose-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="sm:col-span-2">
              <label class="text-xs text-slate-500">Alamat lengkap</label>
              <textarea
                name="address_full"
                rows="3"
                placeholder="Jalan, nomor rumah, RT RW, patokan"
                class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200 @error('address_full') border-rose-300 ring-rose-200 @enderror"
              >{{ old('address_full') }}</textarea>
              @error('address_full') <div class="text-xs text-rose-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
              <label class="text-xs text-slate-500">Kecamatan</label>
              <input
                type="text"
                name="district"
                value="{{ old('district') }}"
                placeholder="Kecamatan"
                class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200 @error('district') border-rose-300 ring-rose-200 @enderror"
              />
              @error('district') <div class="text-xs text-rose-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
              <label class="text-xs text-slate-500">Kabupaten atau Kota</label>
              <input
                type="text"
                name="city"
                value="{{ old('city') }}"
                placeholder="Kabupaten atau Kota"
                class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200 @error('city') border-rose-300 ring-rose-200 @enderror"
              />
              @error('city') <div class="text-xs text-rose-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
              <label class="text-xs text-slate-500">Provinsi</label>
              <input
                type="text"
                name="province"
                value="{{ old('province') }}"
                placeholder="Provinsi"
                class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200 @error('province') border-rose-300 ring-rose-200 @enderror"
              />
              @error('province') <div class="text-xs text-rose-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
              <label class="text-xs text-slate-500">Jenis kelamin</label>
              <select
                name="gender"
                class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200 @error('gender') border-rose-300 ring-rose-200 @enderror"
              >
                <option value="">Pilih</option>
                <option value="M" @selected(old('gender') === 'M')>Laki-laki</option>
                <option value="F" @selected(old('gender') === 'F')>Perempuan</option>
              </select>
              @error('gender') <div class="text-xs text-rose-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
              <label class="text-xs text-slate-500">Usia</label>
              <input
                type="number"
                name="age"
                value="{{ old('age') }}"
                placeholder="contoh 28"
                class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200 @error('age') border-rose-300 ring-rose-200 @enderror"
              />
              @error('age') <div class="text-xs text-rose-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
              <label class="text-xs text-slate-500">Berat badan (kg)</label>
              <input
                type="number"
                name="weight"
                value="{{ old('weight') }}"
                placeholder="contoh 65"
                class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200 @error('weight') border-rose-300 ring-rose-200 @enderror"
              />
              @error('weight') <div class="text-xs text-rose-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="sm:col-span-2">
              <label class="text-xs text-slate-500">Keluhan</label>
              <input
                type="text"
                name="complaint"
                value="{{ old('complaint') }}"
                placeholder="contoh: nyeri lutut, sulit tidur, kolesterol"
                class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200 @error('complaint') border-rose-300 ring-rose-200 @enderror"
              />
              @error('complaint') <div class="text-xs text-rose-600 mt-1">{{ $message }}</div> @enderror
            </div>
          </div>
        </div>

        {{-- NOTE: section transaksi & status kamu tetap ADA, tapi tidak disimpan dulu (biar tidak ubah struktur) --}}
        {{-- DATA TRANSAKSI (UI) --}}
        <div class="rounded-2xl border border-slate-100 p-4">
          <div>
            <div class="text-xs text-slate-500">Section</div>
            <div class="font-semibold">Data Transaksi (opsional UI)</div>
          </div>

          <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="sm:col-span-2">
              <label class="text-xs text-slate-500">Produk yang pernah dibeli</label>
              <input type="text" name="products_ever" value="{{ old('products_ever') }}" placeholder="Pisahkan dengan koma"
                class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200" />
            </div>

            <div>
              <label class="text-xs text-slate-500">Jumlah produk yang dibeli</label>
              <input type="number" name="total_qty" value="{{ old('total_qty') }}" placeholder="contoh 3"
                class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200" />
            </div>

            <div>
              <label class="text-xs text-slate-500">Tanggal pembelian</label>
              <input type="date" name="purchase_date" value="{{ old('purchase_date') }}"
                class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200" />
            </div>

            <div>
              <label class="text-xs text-slate-500">Total nilai pembelian</label>
              <input type="number" name="total_amount" value="{{ old('total_amount') }}" placeholder="contoh 350000"
                class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200" />
            </div>

            <div>
              <label class="text-xs text-slate-500">Channel pembelian pertama</label>
              <select name="first_channel"
                class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200">
                <option value="">Pilih</option>
                <option @selected(old('first_channel')==='Meta')>Meta</option>
                <option @selected(old('first_channel')==='Snack')>Snack</option>
                <option @selected(old('first_channel')==='Shopee')>Shopee</option>
                <option @selected(old('first_channel')==='Tiktok')>Tiktok</option>
              </select>
            </div>

            <div class="sm:col-span-2">
              <label class="text-xs text-slate-500">CLV (analisis data) catatan</label>
              <input type="text" name="clv_note" value="{{ old('clv_note') }}" placeholder="contoh: CLV tinggi, repeat stabil"
                class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200" />
            </div>
          </div>
        </div>

        {{-- STATUS CUSTOMER (UI) --}}
        <div class="rounded-2xl border border-slate-100 p-4">
          <div>
            <div class="text-xs text-slate-500">Section</div>
            <div class="font-semibold">Status Customer</div>
          </div>

          <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="text-xs text-slate-500">Status customer</label>
              <select name="status_customer"
                class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200">
                <option value="">Pilih</option>
                <option @selected(old('status_customer')==='New')>New</option>
                <option @selected(old('status_customer')==='Active')>Active</option>
                <option @selected(old('status_customer')==='Warm')>Warm</option>
                <option @selected(old('status_customer')==='Cold')>Cold</option>
                <option @selected(old('status_customer')==='Dormant')>Dormant</option>
                <option @selected(old('status_customer')==='Lost')>Lost</option>
              </select>
              <div class="mt-1 text-xs text-slate-500">
                Active 1-30 hari, Warm 31-60 hari, Cold 61-150 hari, Dormant 151+ hari.
              </div>
            </div>

            <div>
              <label class="text-xs text-slate-500">Repeat Order (RO)</label>
              <input type="number" name="ro" value="{{ old('ro') }}" placeholder="contoh 1, 2, 3..."
                class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200" />
              <div class="mt-1 text-xs text-slate-500">
                Contoh label: RO 1 Active, RO 3 Warm.
              </div>
            </div>
          </div>
        </div>

        {{-- ACTIONS --}}
        <div class="sticky bottom-0 bg-white pt-2 pb-1">
          <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-4">
            <button type="button" @click="openCreate=false"
              class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 transition text-sm">
              Batal
            </button>

            {{-- INI YANG DIUBAH: SUBMIT --}}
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
