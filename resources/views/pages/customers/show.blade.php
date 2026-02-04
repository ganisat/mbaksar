@extends('layouts.app', [
  'title' => 'Detail Customer',
  'pageTitle' => 'Detail Customer',
  'pageSubtitle' => 'Profil, transaksi, status customer, dan ringkasan RO.'
])

@section('content')
  @php
    $status = $customer->customer_status;
    $badge = match($status) {
      'Active' => 'bg-emerald-50 text-emerald-700',
      'Warm' => 'bg-amber-50 text-amber-700',
      'Cold' => 'bg-sky-50 text-sky-700',
      'Dormant' => 'bg-rose-50 text-rose-700',
      default => 'bg-slate-100 text-slate-700',
    };
  @endphp

  <!-- Top actions -->
  <div class="flex items-center justify-between gap-3">
    <a
      href="{{ route('customers.index') }}"
      class="text-sm px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 transition"
    >
      ← Kembali
    </a>

    <div class="flex items-center gap-2">
      <span class="text-xs px-2 py-1 rounded-lg {{ $badge }}">{{ $customer->customer_status }}</span>
      <span class="text-xs px-2 py-1 rounded-lg bg-slate-100 text-slate-700">{{ $customer->ro_status_label }}</span>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
    <!-- Data Customer -->
    <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
      <div class="text-sm text-slate-500">Data Customer</div>
      <div class="mt-1 font-semibold text-lg truncate">{{ $customer->name }}</div>

      <div class="mt-4 space-y-2 text-sm">
        <div class="flex justify-between gap-3">
          <span class="text-slate-500">No WhatsApp utama</span>
          <span class="font-medium">{{ $customer->whatsapp ?? '-' }}</span>
        </div>

        <div class="pt-2 border-t border-slate-100">
          <div class="text-slate-500">Alamat lengkap</div>
          <div class="mt-1 text-slate-800">{{ $customer->address_full ?? '-' }}</div>
          <div class="mt-1 text-xs text-slate-500">
            {{ $customer->district ?? '-' }}, {{ $customer->city ?? '-' }}, {{ $customer->province ?? '-' }}
          </div>
        </div>

        <div class="pt-2 border-t border-slate-100 space-y-2">
          <div class="flex justify-between gap-3">
            <span class="text-slate-500">Usia</span>
            <span class="font-medium">{{ $customer->age ? $customer->age . ' tahun' : '-' }}</span>
          </div>
          <div class="flex justify-between gap-3">
            <span class="text-slate-500">Berat badan</span>
            <span class="font-medium">{{ $customer->weight ? $customer->weight . ' kg' : '-' }}</span>
          </div>
          <div class="flex justify-between gap-3">
            <span class="text-slate-500">Jenis kelamin</span>
            <span class="font-medium">
              @if($customer->gender === 'M') Laki-laki
              @elseif($customer->gender === 'F') Perempuan
              @else -
              @endif
            </span>
          </div>
          <div class="flex justify-between gap-3">
            <span class="text-slate-500">Keluhan</span>
            <span class="font-medium">{{ $customer->complaint ?? '-' }}</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Data Transaksi -->
    <div class="lg:col-span-2 rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
          <div class="text-sm text-slate-500">Data Transaksi</div>
          <div class="font-semibold">Ringkasan pembelian</div>
        </div>

        <div class="text-sm text-slate-600">
          Channel pembelian pertama:
          <span class="font-semibold text-slate-900">{{ $firstChannel ?? '-' }}</span>
        </div>
      </div>

      <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3">
        <div class="rounded-2xl border border-slate-100 p-4">
          <div class="text-xs text-slate-500">Frekuensi pembelian</div>
          <div class="mt-1 font-semibold">
            @php $freq = $customer->purchase_frequency_days; @endphp
            {{ $freq ? $freq . ' hari sekali' : '-' }}
          </div>
        </div>

        <div class="rounded-2xl border border-slate-100 p-4">
          <div class="text-xs text-slate-500">Repeat order</div>
          <div class="mt-1 font-semibold">RO {{ $customer->ro }}</div>
        </div>

        <div class="rounded-2xl border border-slate-100 p-4">
          <div class="text-xs text-slate-500">Total nilai pembelian (CLV)</div>
          <div class="mt-1 font-semibold">Rp {{ number_format($customer->clv, 0, ',', '.') }}</div>
        </div>

        <div class="rounded-2xl border border-slate-100 p-4">
          <div class="text-xs text-slate-500">Jumlah produk dibeli</div>
          <div class="mt-1 font-semibold">{{ $totalQty }}</div>
        </div>
      </div>

      <div class="mt-5">
        <div class="text-sm font-semibold">Produk yang pernah dibeli</div>

        <div class="mt-3 overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="text-slate-500">
              <tr class="border-b border-slate-100">
                <th class="text-left py-2">Produk</th>
                <th class="text-right py-2">Total qty</th>
              </tr>
            </thead>
            <tbody>
              @forelse($productSummary as $p)
                <tr class="border-b border-slate-50 hover:bg-slate-50/60">
                  <td class="py-3 font-medium">{{ $p['product'] }}</td>
                  <td class="py-3 text-right">{{ $p['qty'] }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="2" class="py-6 text-center text-slate-500">Belum ada transaksi.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div class="mt-5">
        <div class="text-sm font-semibold">Estimasi produk habis</div>
        <div class="mt-2 grid grid-cols-1 md:grid-cols-2 gap-3">
          @php $finish = $customer->estimated_products_finish; @endphp

          @forelse($finish as $f)
            <div class="rounded-2xl border border-slate-100 p-4">
              <div class="font-medium truncate">{{ $f['product'] }}</div>
              <div class="mt-1 text-sm text-slate-600">
                Estimasi habis: <span class="font-semibold">{{ $f['estimated_finish_at'] }}</span>
              </div>
              <div class="mt-1 text-xs text-slate-500">
                Perkiraan: {{ $f['estimated_days'] }} hari · Qty: {{ $f['qty'] }}
              </div>
            </div>
          @empty
            <div class="text-sm text-slate-500">Belum ada estimasi (product belum punya estimated_days_to_finish).</div>
          @endforelse
        </div>
      </div>
    </div>
  </div>
@endsection
