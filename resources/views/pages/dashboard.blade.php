@extends('layouts.app', [
  'title' => 'Overview',
  'pageTitle' => 'Overview',
  'pageSubtitle' => 'Ringkasan cepat performa dan aktivitas terbaru.'
])

@section('content')
  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    @foreach ([
      ['label' => 'Revenue', 'value' => 'Rp 128.400.000', 'hint' => '+12% minggu ini'],
      ['label' => 'Orders', 'value' => '1.284', 'hint' => '+5% minggu ini'],
      ['label' => 'Conversion', 'value' => '3.42%', 'hint' => 'Stabil'],
      ['label' => 'Refund', 'value' => '0.8%', 'hint' => 'Turun'],
    ] as $c)
      <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm hover:shadow transition-shadow">
        <div class="text-sm text-slate-500">{{ $c['label'] }}</div>
        <div class="mt-2 text-2xl font-semibold tracking-tight">{{ $c['value'] }}</div>
        <div class="mt-2 text-xs text-slate-500">{{ $c['hint'] }}</div>
      </div>
    @endforeach
  </div>

  <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
    <div class="xl:col-span-2 rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-sm text-slate-500">Activity</div>
          <div class="font-semibold">Latest orders</div>
        </div>
        <button class="text-sm px-3 py-2 rounded-xl hover:bg-slate-50">Lihat semua</button>
      </div>

      <div class="mt-4 overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="text-slate-500">
            <tr class="border-b border-slate-100">
              <th class="text-left py-2">Order</th>
              <th class="text-left py-2">Customer</th>
              <th class="text-left py-2">Status</th>
              <th class="text-right py-2">Total</th>
            </tr>
          </thead>
          <tbody>
            @foreach ([
              ['id'=>'260126PVGDZPD','name'=>'Sahada Laku Utama','status'=>'Unpaid','total'=>'Rp 249.000'],
              ['id'=>'260117JARBWAF','name'=>'Sahada Laku Utama','status'=>'Paid','total'=>'Rp 389.000'],
              ['id'=>'260126KJMOWWG','name'=>'Customer Baru','status'=>'COD','total'=>'Rp 279.000'],
            ] as $r)
              <tr class="border-b border-slate-50 hover:bg-slate-50/60">
                <td class="py-3 font-medium">{{ $r['id'] }}</td>
                <td class="py-3">{{ $r['name'] }}</td>
                <td class="py-3">
                  <span class="px-2 py-1 rounded-lg text-xs
                    {{ $r['status']=='Paid' ? 'bg-emerald-50 text-emerald-700' : '' }}
                    {{ $r['status']=='Unpaid' ? 'bg-amber-50 text-amber-700' : '' }}
                    {{ $r['status']=='COD' ? 'bg-slate-100 text-slate-700' : '' }}
                  ">
                    {{ $r['status'] }}
                  </span>
                </td>
                <td class="py-3 text-right">{{ $r['total'] }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
      <div class="text-sm text-slate-500">Quick actions</div>
      <div class="mt-1 font-semibold">Shortcuts</div>

      <div class="mt-4 space-y-2">
        <a class="block w-full text-left px-4 py-3 rounded-2xl border border-slate-100 hover:bg-slate-50 transition" href="#">
          ➕ Buat Order
          <div class="text-xs text-slate-500 mt-1">Tambah transaksi baru</div>
        </a>
        <a class="block w-full text-left px-4 py-3 rounded-2xl border border-slate-100 hover:bg-slate-50 transition" href="#">
          📦 Upload Ekspedisi
          <div class="text-xs text-slate-500 mt-1">Generate resi cepat</div>
        </a>
        <a class="block w-full text-left px-4 py-3 rounded-2xl border border-slate-100 hover:bg-slate-50 transition" href="#">
          📊 Export Laporan
          <div class="text-xs text-slate-500 mt-1">Unduh ringkasan</div>
        </a>
      </div>
    </div>
  </div>
@endsection
    