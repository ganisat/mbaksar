@extends('layouts.app', [
  'title' => 'Follow-Up & Reminder',
  'pageTitle' => 'Follow-Up & Reminder',
  'pageSubtitle' => 'Kelola jadwal follow up, reminder, dan status eksekusi.'
])

@section('content')
@php
  // biar modal auto terbuka kalau error validasi
  $openCreate = $errors->any();
@endphp

<div x-data="{ openCreate: {{ $openCreate ? 'true' : 'false' }} }" class="grid grid-cols-1 xl:grid-cols-3 gap-4">

  <!-- Left: Form / Quick create -->
  <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
    <div class="flex items-start justify-between gap-3">
      <div>
        <div class="text-sm text-slate-500">Quick Create</div>
        <div class="font-semibold">Buat Reminder</div>
      </div>

      <form method="POST" action="{{ route('followups.generate') }}">
        @csrf
        <input type="hidden" name="min" value="Warm">
        <button
          class="px-3 py-2 rounded-xl border border-slate-200 text-sm hover:bg-slate-50 transition"
          type="submit"
          title="Buat reminder otomatis untuk customer lama tidak beli"
        >
          Auto
        </button>
      </form>
    </div>

    @if(session('success'))
      <div class="mt-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
        {{ session('success') }}
      </div>
    @endif

    <form method="POST" action="{{ route('followups.store') }}" class="mt-4 space-y-3">
      @csrf

      <div>
        <label class="text-xs text-slate-500">Customer</label>
        <select
          name="customer_id"
          class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200 @error('customer_id') border-rose-300 @enderror"
          required
        >
          <option value="">Pilih customer</option>
          @foreach($customers as $c)
            <option value="{{ $c->id }}" @selected(old('customer_id') == $c->id)>
              {{ $c->name }} {{ $c->whatsapp ? ' - ' . $c->whatsapp : '' }}
            </option>
          @endforeach
        </select>
        @error('customer_id') <div class="text-xs text-rose-600 mt-1">{{ $message }}</div> @enderror
      </div>

      <div>
        <label class="text-xs text-slate-500">Tipe</label>
        <select
          name="type"
          class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200 @error('type') border-rose-300 @enderror"
          required
        >
          <option value="Follow Up" @selected(old('type')==='Follow Up')>Follow Up</option>
          <option value="Reminder" @selected(old('type')==='Reminder')>Reminder</option>
          <option value="After Sales" @selected(old('type')==='After Sales')>After Sales</option>
        </select>
        @error('type') <div class="text-xs text-rose-600 mt-1">{{ $message }}</div> @enderror
      </div>

      <div>
        <label class="text-xs text-slate-500">Jadwal</label>
        <input
          name="scheduled_at"
          type="datetime-local"
          value="{{ old('scheduled_at') }}"
          class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200 @error('scheduled_at') border-rose-300 @enderror"
          required
        />
        @error('scheduled_at') <div class="text-xs text-rose-600 mt-1">{{ $message }}</div> @enderror
      </div>

      <div>
        <label class="text-xs text-slate-500">Catatan</label>
        <textarea
          name="note"
          rows="3"
          placeholder="Contoh: follow up pembayaran, tawarkan loyalty..."
          class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200"
        >{{ old('note') }}</textarea>
      </div>

      <button
        type="submit"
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

      <form method="GET" class="flex items-center gap-2 w-full sm:w-auto">
        <input
          type="text"
          name="q"
          value="{{ request('q') }}"
          placeholder="Cari..."
          class="w-full sm:w-64 rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200"
        />

        <select
          name="status"
          class="rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200"
        >
          <option value="">Semua</option>
          <option value="followup" @selected(request('status')==='followup')>Follow Up</option>
          <option value="pending"  @selected(request('status')==='pending')>Pending</option>
          <option value="done"     @selected(request('status')==='done')>Done</option>
          <option value="overdue"  @selected(request('status')==='overdue')>Overdue</option>
        </select>

        <button class="px-3 py-2 rounded-xl bg-slate-900 text-white text-sm hover:opacity-90 transition">
          Filter
        </button>

        <a href="{{ route('followups.index') }}"
           class="px-3 py-2 rounded-xl border border-slate-200 text-sm hover:bg-slate-50 transition">
          Reset
        </a>
      </form>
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
          @forelse($followups as $r)
            @php
              $isOverdue = $r->status !== 'done' && $r->scheduled_at && $r->scheduled_at->isPast();
              $label = $isOverdue ? 'Overdue' : ucfirst($r->status);

              $statusClass = $r->status === 'done'
                ? 'bg-emerald-50 text-emerald-700'
                : ($isOverdue ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700');
            @endphp

            <tr class="border-b border-slate-50 hover:bg-slate-50/60">
              <td class="py-3 whitespace-nowrap">
                {{ optional($r->scheduled_at)->format('Y-m-d H:i') }}
              </td>
              <td class="py-3 font-medium">
                {{ $r->customer?->name ?? '-' }}
                <div class="text-xs text-slate-500">{{ $r->customer?->whatsapp ?? '-' }}</div>
              </td>
              <td class="py-3">
                <span class="text-xs px-2 py-1 rounded-lg bg-slate-100 text-slate-700">
                  {{ $r->type }}
                </span>
                @if($r->note)
                  <div class="text-xs text-slate-500 mt-1">{{ \Illuminate\Support\Str::limit($r->note, 60) }}</div>
                @endif
              </td>
              <td class="py-3">
                <span class="text-xs px-2 py-1 rounded-lg {{ $statusClass }}">
                  {{ $label }}
                </span>
              </td>
              <td class="py-3 text-right whitespace-nowrap">
                @if($r->status !== 'done')
                  <form method="POST" action="{{ route('followups.done', $r) }}" class="inline">
                    @csrf
                    @method('PATCH')
                    <button class="px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 transition">
                      Tandai Done
                    </button>
                  </form>
                @else
                  <span class="text-xs text-slate-500">Selesai</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="py-6 text-center text-slate-500">
                Tidak ada jadwal follow up.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-4">
      {{ $followups->links() }}
    </div>
  </div>

</div>
@endsection
