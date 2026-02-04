@extends('layouts.app', [
  'title' => 'Riwayat Interaksi',
  'pageTitle' => 'Riwayat Interaksi (Customer)',
  'pageSubtitle' => 'Timeline customer: order, keluhan, solusi, CS, catatan internal, dan reminder.'
])

@section('content')
<div x-data="{ openCreate: {{ $errors->any() ? 'true' : 'false' }} }" class="space-y-4">

  <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div>
        <div class="font-semibold">Riwayat Interaksi</div>
        <div class="text-sm text-slate-500">Cari berdasarkan nama, nomor, produk, keluhan, atau solusi.</div>
      </div>

      <div class="flex items-center gap-2">
        <button
          type="button"
          @click="openCreate = true"
          class="px-3 py-2 rounded-xl bg-slate-900 text-white text-sm hover:opacity-90 transition"
        >
          Tambah Log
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
          placeholder="Nama/WA/produk/keluhan/solusi..."
          class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-slate-200"
        />
      </div>

      <div>
        <label class="text-xs text-slate-500">Channel</label>
        <select name="channel" class="mt-1 rounded-xl border border-slate-200 px-3 py-2 text-sm">
          <option value="">Semua</option>
          @foreach($channels as $ch)
            <option value="{{ $ch }}" @selected(request('channel')===$ch)>{{ $ch }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="text-xs text-slate-500">Reminder</label>
        <select name="reminder" class="mt-1 rounded-xl border border-slate-200 px-3 py-2 text-sm">
          <option value="">Semua</option>
          <option value="due" @selected(request('reminder')==='due')>Due</option>
          <option value="done" @selected(request('reminder')==='done')>Done</option>
        </select>
      </div>

      <div class="flex items-center gap-2">
        <button class="mt-5 px-3 py-2 rounded-xl bg-slate-900 text-white text-sm hover:opacity-90 transition">
          Terapkan
        </button>
        <a href="{{ route('interactions.index') }}"
           class="mt-5 px-3 py-2 rounded-xl border border-slate-200 text-sm hover:bg-slate-50 transition">
          Reset
        </a>
      </div>
    </form>
  </div>

  {{-- TABLE --}}
  <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
    <div class="mt-1 overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="text-slate-500">
          <tr class="border-b border-slate-100">
            <th class="text-left py-2">Waktu</th>
            <th class="text-left py-2">Customer</th>
            <th class="text-left py-2">Channel</th>
            <th class="text-left py-2">Ringkasan</th>
            <th class="text-right py-2">Reminder</th>
          </tr>
        </thead>

        <tbody>
          @forelse($interactions as $r)
            <tr class="border-b border-slate-50 hover:bg-slate-50/60">
              <td class="py-3 whitespace-nowrap">
                {{ optional($r->interaction_at)->format('Y-m-d H:i') }}
              </td>

              <td class="py-3">
                <div class="font-medium">{{ $r->customer?->name ?? '-' }}</div>
                <div class="text-xs text-slate-500">{{ $r->customer?->whatsapp ?? '-' }}</div>
              </td>

              <td class="py-3">
                <span class="text-xs px-2 py-1 rounded-lg bg-slate-100 text-slate-700">
                  {{ $r->channel }}
                </span>
                @if($r->handled_by)
                  <div class="text-xs text-slate-500 mt-1">CS: <span class="font-medium">{{ $r->handled_by }}</span></div>
                @endif
              </td>

              <td class="py-3 text-slate-700 min-w-[340px]">
                @if($r->order_date || $r->order_products)
                  <div class="text-xs text-slate-500">
                    Order: <span class="font-medium">{{ $r->order_date ? \Carbon\Carbon::parse($r->order_date)->format('Y-m-d') : '-' }}</span>
                    · Produk: <span class="font-medium">{{ $r->order_products ?? '-' }}</span>
                  </div>
                @endif

                @if($r->complaint)
                  <div class="mt-1">
                    <span class="text-xs text-slate-500">Keluhan:</span>
                    <span class="font-medium">{{ $r->complaint }}</span>
                  </div>
                @endif

                @if($r->solution)
                  <div class="mt-1 text-slate-700">
                    <span class="text-xs text-slate-500">Solusi:</span>
                    {{ \Illuminate\Support\Str::limit($r->solution, 120) }}
                  </div>
                @endif

                @if($r->internal_note)
                  <div class="mt-1 text-xs text-slate-500">
                    Catatan internal: {{ \Illuminate\Support\Str::limit($r->internal_note, 90) }}
                  </div>
                @endif
              </td>

              <td class="py-3 text-right whitespace-nowrap">
                @if($r->reminder_at)
                  <div class="text-sm font-medium">
                    {{ optional($r->reminder_at)->format('Y-m-d H:i') }}
                  </div>
                  <div class="text-xs {{ $r->reminder_done ? 'text-emerald-700' : 'text-amber-700' }}">
                    {{ $r->reminder_done ? 'Done' : 'Due' }}
                  </div>
                @else
                  <span class="text-xs text-slate-400">-</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="py-6 text-center text-slate-500">
                Belum ada log interaksi.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-4">
      {{ $interactions->links() }}
    </div>
  </div>

  {{-- MODAL ADD LOG --}}
  <div x-show="openCreate" x-transition.opacity class="fixed inset-0 z-50 flex items-end sm:items-center justify-center" style="display:none;">
    <div class="absolute inset-0 bg-black/40" @click="openCreate=false"></div>

    <div x-transition class="relative w-full sm:max-w-3xl bg-white rounded-t-3xl sm:rounded-3xl shadow-xl border border-slate-100 max-h-[88vh] overflow-auto">
      <div class="p-4 sm:p-5 border-b border-slate-100 flex items-start justify-between gap-3">
        <div class="min-w-0">
          <div class="text-sm text-slate-500">Tambah Log</div>
          <div class="text-lg font-semibold truncate">Interaksi Customer</div>
        </div>
        <button type="button" class="shrink-0 p-2 rounded-xl hover:bg-slate-50 transition" @click="openCreate=false" aria-label="Close">✕</button>
      </div>

      <form method="POST" action="{{ route('interactions.store') }}" class="p-4 sm:p-5 space-y-5">
        @csrf

        @if($errors->any())
          <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            Ada data yang belum valid. Cek input yang merah.
          </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div class="sm:col-span-2">
            <label class="text-xs text-slate-500">Customer</label>
            <select name="customer_id" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm @error('customer_id') border-rose-300 @enderror" required>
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
            <label class="text-xs text-slate-500">Waktu interaksi</label>
            <input type="datetime-local" name="interaction_at" value="{{ old('interaction_at') }}"
              class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm @error('interaction_at') border-rose-300 @enderror" required />
            @error('interaction_at') <div class="text-xs text-rose-600 mt-1">{{ $message }}</div> @enderror
          </div>

          <div>
            <label class="text-xs text-slate-500">Channel</label>
            <select name="channel" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm @error('channel') border-rose-300 @enderror" required>
              <option value="">Pilih</option>
              @foreach($channels as $ch)
                <option value="{{ $ch }}" @selected(old('channel') === $ch)>{{ $ch }}</option>
              @endforeach
            </select>
            @error('channel') <div class="text-xs text-rose-600 mt-1">{{ $message }}</div> @enderror
          </div>

          <div>
            <label class="text-xs text-slate-500">Tanggal order (opsional)</label>
            <input type="date" name="order_date" value="{{ old('order_date') }}"
              class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" />
          </div>

          <div>
            <label class="text-xs text-slate-500">Produk dibeli (opsional)</label>
            <input type="text" name="order_products" value="{{ old('order_products') }}"
              placeholder="Gamamilk x1, Etacefit x2"
              class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" />
          </div>

          <div class="sm:col-span-2">
            <label class="text-xs text-slate-500">Keluhan / Komplain</label>
            <input type="text" name="complaint" value="{{ old('complaint') }}"
              placeholder="contoh: insomnia, nyeri sendi, paket rusak"
              class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" />
          </div>

          <div class="sm:col-span-2">
            <label class="text-xs text-slate-500">Solusi CS / Riwayat follow up</label>
            <textarea name="solution" rows="3"
              placeholder="contoh: edukasi cara pakai, follow up 3 hari, kirim ulang paket"
              class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">{{ old('solution') }}</textarea>
          </div>

          <div>
            <label class="text-xs text-slate-500">CS yang menangani</label>
            <input type="text" name="handled_by" value="{{ old('handled_by') }}"
              placeholder="contoh: CS Aulia"
              class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" />
          </div>

          <div>
            <label class="text-xs text-slate-500">Reminder follow up (opsional)</label>
            <input type="datetime-local" name="reminder_at" value="{{ old('reminder_at') }}"
              class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" />
          </div>

          <div class="sm:col-span-2">
            <label class="text-xs text-slate-500">Catatan internal</label>
            <textarea name="internal_note" rows="2"
              placeholder="catatan khusus internal tim, jangan kirim ke customer"
              class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">{{ old('internal_note') }}</textarea>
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
