@extends('layouts.app', [
  'title' => 'Riwayat Interaksi',
  'pageTitle' => 'Riwayat Interaksi (Customer)',
  'pageSubtitle' => 'Log chat, telepon, dan aktivitas customer.'
])

@section('content')
  <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div>
        <div class="font-semibold">Riwayat Interaksi</div>
        <div class="text-sm text-slate-500">Cari cepat berdasarkan nama, nomor, atau channel.</div>
      </div>

      <div class="flex items-center gap-2">
        <input
          type="text"
          placeholder="Cari interaksi..."
          class="w-full sm:w-64 rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200"
        />
        <button class="px-3 py-2 rounded-xl bg-slate-900 text-white text-sm hover:opacity-90 transition">
          Tambah Log
        </button>
      </div>
    </div>

    <div class="mt-4 overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="text-slate-500">
          <tr class="border-b border-slate-100">
            <th class="text-left py-2">Waktu</th>
            <th class="text-left py-2">Customer</th>
            <th class="text-left py-2">Channel</th>
            <th class="text-left py-2">Catatan</th>
            <th class="text-right py-2">Aksi</th>
          </tr>
        </thead>

        <tbody>
          @php
            $rows = [
              ['time'=>'2026-02-04 10:15','name'=>'Sahada Laku Utama','channel'=>'WhatsApp','note'=>'Follow up pembayaran'],
              ['time'=>'2026-02-03 14:10','name'=>'Customer Baru','channel'=>'Chat','note'=>'Tanya status pengiriman'],
              ['time'=>'2026-02-01 09:20','name'=>'Repeat Buyer','channel'=>'Call','note'=>'Komplain packaging'],
            ];
          @endphp

          @foreach($rows as $r)
            <tr class="border-b border-slate-50 hover:bg-slate-50/60">
              <td class="py-3 whitespace-nowrap">{{ $r['time'] }}</td>
              <td class="py-3 font-medium">{{ $r['name'] }}</td>
              <td class="py-3">
                <span class="text-xs px-2 py-1 rounded-lg bg-slate-100 text-slate-700">
                  {{ $r['channel'] }}
                </span>
              </td>
              <td class="py-3 text-slate-700">{{ $r['note'] }}</td>
              <td class="py-3 text-right">
                <button class="px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 transition">
                  Detail
                </button>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endsection
