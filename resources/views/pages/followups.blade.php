@extends('layouts.app', [
  'title' => 'Follow-Up & Reminder',
  'pageTitle' => 'Follow-Up & Reminder',
  'pageSubtitle' => 'Kelola jadwal follow up, reminder, dan status eksekusi.'
])

@section('content')
  <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
    <!-- Left: Form / Quick create -->
    <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-sm text-slate-500">Quick Create</div>
          <div class="font-semibold">Buat Reminder</div>
        </div>
      </div>

      <form class="mt-4 space-y-3">
        <div>
          <label class="text-xs text-slate-500">Customer</label>
          <input
            type="text"
            placeholder="Nama customer..."
            class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200"
          />
        </div>

        <div>
          <label class="text-xs text-slate-500">Tipe</label>
          <select class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200">
            <option>Follow Up</option>
            <option>Reminder</option>
            <option>After Sales</option>
          </select>
        </div>

        <div>
          <label class="text-xs text-slate-500">Jadwal</label>
          <input
            type="datetime-local"
            class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200"
          />
        </div>

        <div>
          <label class="text-xs text-slate-500">Catatan</label>
          <textarea
            rows="3"
            placeholder="Contoh: follow up pembayaran, tawarkan loyalty..."
            class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200"
          ></textarea>
        </div>

        <button
          type="button"
          class="w-full px-3 py-2.5 rounded-xl bg-slate-900 text-white text-sm hover:opacity-90 transition"
        >
          Simpan
        </button>
      </form>
    </div>

    <!-- Right: List -->
    <div class="xl:col-span-2 rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
          <div class="text-sm text-slate-500">Queue</div>
          <div class="font-semibold">Jadwal Follow Up</div>
        </div>

        <div class="flex items-center gap-2">
          <input
            type="text"
            placeholder="Cari..."
            class="w-full sm:w-64 rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200"
          />
          <select class="rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200">
            <option>Semua</option>
            <option>Pending</option>
            <option>Done</option>
            <option>Overdue</option>
          </select>
        </div>
      </div>

      <div class="mt-4 overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="text-slate-500">
            <tr class="border-b border-slate-100">
              <th class="text-left py-2">Waktu</th>
              <th class="text-left py-2">Customer</th>
              <th class="text-left py-2">Tipe</th>
              <th class="text-left py-2">Status</th>
              <th class="text-right py-2">Aksi</th>
            </tr>
          </thead>

          <tbody>
            @php
              $rows = [
                ['time'=>'2026-02-04 16:00','name'=>'Sahada Laku Utama','type'=>'Follow Up','status'=>'Pending'],
                ['time'=>'2026-02-05 10:00','name'=>'Customer Baru','type'=>'Reminder','status'=>'Pending'],
                ['time'=>'2026-02-03 09:30','name'=>'Repeat Buyer','type'=>'After Sales','status'=>'Done'],
              ];
            @endphp

            @foreach($rows as $r)
              @php
                $statusClass = match($r['status']) {
                  'Done' => 'bg-emerald-50 text-emerald-700',
                  'Overdue' => 'bg-rose-50 text-rose-700',
                  default => 'bg-amber-50 text-amber-700',
                };
              @endphp

              <tr class="border-b border-slate-50 hover:bg-slate-50/60">
                <td class="py-3 whitespace-nowrap">{{ $r['time'] }}</td>
                <td class="py-3 font-medium">{{ $r['name'] }}</td>
                <td class="py-3">
                  <span class="text-xs px-2 py-1 rounded-lg bg-slate-100 text-slate-700">
                    {{ $r['type'] }}
                  </span>
                </td>
                <td class="py-3">
                  <span class="text-xs px-2 py-1 rounded-lg {{ $statusClass }}">
                    {{ $r['status'] }}
                  </span>
                </td>
                <td class="py-3 text-right">
                  <button class="px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 transition">
                    Tandai Done
                  </button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection
