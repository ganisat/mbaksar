@extends('layouts.app', [
  'title' => 'Program Loyalty',
  'pageTitle' => 'Program Loyalty',
  'pageSubtitle' => 'Kelola poin, expiry 6 bulan, dan riwayat reward.'
])

@section('content')
@php
  $openReward = $errors->any() && (old('form') === 'reward');
@endphp

<div x-data="{ openRedeem:false, openReward:false }" class="space-y-4">

  @if(session('success'))
    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
      {{ session('success') }}
    </div>
  @endif
  @if(session('error'))
    <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
      {{ session('error') }}
    </div>
  @endif

  <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
    <!-- Summary cards -->
    <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
      <div class="text-sm text-slate-500">Members</div>
      <div class="mt-1 text-2xl font-semibold tracking-tight">{{ (int)$members }}</div>
      <div class="mt-2 text-xs text-slate-500">Customer yang punya poin</div>
    </div>

    <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
      <div class="text-sm text-slate-500">Points Issued</div>
      <div class="mt-1 text-2xl font-semibold tracking-tight">{{ number_format((int)$issued7d, 0, ',', '.') }}</div>
      <div class="mt-2 text-xs text-slate-500">7 hari terakhir</div>
    </div>

    <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
      <div class="text-sm text-slate-500">Redeem Rate</div>
      <div class="mt-1 text-2xl font-semibold tracking-tight">{{ $redeemRate }}%</div>
      <div class="mt-2 text-xs text-slate-500">Perbandingan redeem dan issued (7 hari)</div>
    </div>

    <!-- Members table -->
    <div class="xl:col-span-2 rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
          <div class="text-sm text-slate-500">Members</div>
          <div class="font-semibold">Saldo Poin Customer</div>
        </div>

        <div class="flex items-center gap-2">
          <form method="POST" action="{{ route('loyalty.recalc') }}">
            @csrf
            <button class="px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 transition text-sm">
              Recalc Poin
            </button>
          </form>

          <button
            type="button"
            @click="openRedeem=true"
            class="px-3 py-2 rounded-xl bg-slate-900 text-white text-sm hover:opacity-90 transition"
          >
            Redeem Hadiah
          </button>
        </div>
      </div>

      <div class="mt-4 overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="text-slate-500">
            <tr class="border-b border-slate-100">
              <th class="text-left py-2">Customer</th>
              <th class="text-left py-2">WA</th>
              <th class="text-left py-2">Poin</th>
              <th class="text-left py-2">Expiry</th>
            </tr>
          </thead>
          <tbody>
            @foreach($customers as $c)
              @php
                $lp = $pointsMap[$c->id] ?? null;
                $bal = (int) ($lp->points_balance ?? 0);
                $exp = $lp?->expires_at ? $lp->expires_at->format('Y-m-d') : '-';
              @endphp
              <tr class="border-b border-slate-50 hover:bg-slate-50/60">
                <td class="py-3 font-medium">{{ $c->name }}</td>
                <td class="py-3">{{ $c->whatsapp ?? '-' }}</td>
                <td class="py-3">
                  <span class="text-xs px-2 py-1 rounded-lg bg-slate-100 text-slate-700">
                    {{ number_format($bal, 0, ',', '.') }} pts
                  </span>
                </td>
                <td class="py-3 text-slate-600 text-sm">{{ $exp }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="mt-3 text-xs text-slate-500">
        Aturan poin: 150k=150, 200k=200, 250k=250, 300k=300, 350k=350, 400k=400, 500k=500, &gt;500k=600.
        Poin hangus jika lebih dari 6 bulan tidak diklaim.
      </div>
    </div>

    <!-- Rewards -->
    <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
      <div class="flex items-center justify-between gap-3">
        <div>
          <div class="text-sm text-slate-500">Rewards</div>
          <div class="font-semibold">Daftar Reward</div>
        </div>

        <button
          type="button"
          @click="openReward=true"
          class="px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 transition text-sm"
        >
          Tambah
        </button>
      </div>

      <div class="mt-4 space-y-2">
        @forelse($rewards as $r)
          <div class="rounded-2xl border border-slate-100 p-3 hover:bg-slate-50/60 transition">
            <div class="font-medium">{{ $r->name }}</div>
            <div class="text-xs text-slate-500">
              {{ $r->category }} · {{ number_format((int)$r->points_cost, 0, ',', '.') }} pts
              · {{ $r->is_active ? 'active' : 'inactive' }}
            </div>
          </div>
        @empty
          <div class="text-sm text-slate-500">Belum ada reward.</div>
        @endforelse
      </div>

      <div class="mt-4 border-t border-slate-100 pt-4">
        <div class="text-sm font-semibold">Riwayat Redeem (terbaru)</div>
        <div class="mt-2 space-y-2">
          @forelse($redemptions as $x)
            <div class="rounded-2xl border border-slate-100 p-3">
              <div class="text-sm font-medium">{{ $x->customer?->name ?? '-' }}</div>
              <div class="text-xs text-slate-500">
                {{ $x->reward?->name ?? '-' }} · {{ number_format((int)$x->points_used, 0, ',', '.') }} pts
                · {{ $x->created_at->format('Y-m-d') }}
              </div>
              @if($x->note)
                <div class="text-xs text-slate-500 mt-1">{{ $x->note }}</div>
              @endif
            </div>
          @empty
            <div class="text-sm text-slate-500">Belum ada redeem.</div>
          @endforelse
        </div>
      </div>
    </div>
  </div>

  {{-- MODAL REDEEM --}}
  <div x-show="openRedeem" x-transition.opacity class="fixed inset-0 z-50 flex items-end sm:items-center justify-center" style="display:none;">
    <div class="absolute inset-0 bg-black/40" @click="openRedeem=false"></div>

    <div x-transition class="relative w-full sm:max-w-2xl bg-white rounded-t-3xl sm:rounded-3xl shadow-xl border border-slate-100 max-h-[88vh] overflow-auto">
      <div class="p-4 sm:p-5 border-b border-slate-100 flex items-start justify-between gap-3">
        <div class="min-w-0">
          <div class="text-sm text-slate-500">CS Action</div>
          <div class="text-lg font-semibold truncate">Redeem Hadiah</div>
        </div>
        <button type="button" class="shrink-0 p-2 rounded-xl hover:bg-slate-50 transition" @click="openRedeem=false" aria-label="Close">✕</button>
      </div>

      <form method="POST" action="{{ route('loyalty.redeem') }}" class="p-4 sm:p-5 space-y-3">
        @csrf

        <div>
          <label class="text-xs text-slate-500">Customer</label>
          <select name="customer_id" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" required>
            <option value="">Pilih customer</option>
            @foreach($customers as $c)
              <option value="{{ $c->id }}">{{ $c->name }} {{ $c->whatsapp ? ' - ' . $c->whatsapp : '' }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="text-xs text-slate-500">Reward</label>
          <select name="reward_id" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" required>
            <option value="">Pilih reward</option>
            @foreach($rewards as $r)
              @if($r->is_active)
                <option value="{{ $r->id }}">{{ $r->name }} ({{ (int)$r->points_cost }} pts)</option>
              @endif
            @endforeach
          </select>
        </div>

        <div>
          <label class="text-xs text-slate-500">Handled by (opsional)</label>
          <input name="handled_by" placeholder="contoh: CS Aulia"
            class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" />
        </div>

        <div>
          <label class="text-xs text-slate-500">Catatan (opsional)</label>
          <input name="note" placeholder="contoh: klaim hadiah eksklusif"
            class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" />
        </div>

        <div class="sticky bottom-0 bg-white pt-2 pb-1">
          <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-4">
            <button type="button" @click="openRedeem=false"
              class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 transition text-sm">Batal</button>
            <button type="submit"
              class="px-4 py-2 rounded-xl bg-slate-900 text-white hover:opacity-90 transition text-sm">Redeem</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  {{-- MODAL ADD REWARD --}}
  <div x-show="openReward" x-transition.opacity class="fixed inset-0 z-50 flex items-end sm:items-center justify-center" style="display:none;">
    <div class="absolute inset-0 bg-black/40" @click="openReward=false"></div>

    <div x-transition class="relative w-full sm:max-w-2xl bg-white rounded-t-3xl sm:rounded-3xl shadow-xl border border-slate-100 max-h-[88vh] overflow-auto">
      <div class="p-4 sm:p-5 border-b border-slate-100 flex items-start justify-between gap-3">
        <div class="min-w-0">
          <div class="text-sm text-slate-500">Master Data</div>
          <div class="text-lg font-semibold truncate">Tambah Reward</div>
        </div>
        <button type="button" class="shrink-0 p-2 rounded-xl hover:bg-slate-50 transition" @click="openReward=false" aria-label="Close">✕</button>
      </div>

      <form method="POST" action="{{ route('loyalty.rewards.store') }}" class="p-4 sm:p-5 space-y-3">
        @csrf

        <div>
          <label class="text-xs text-slate-500">Nama reward</label>
          <input name="name" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" required />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="text-xs text-slate-500">Kategori</label>
            <select name="category" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
              <option value="reguler">reguler</option>
              <option value="eksklusif">eksklusif</option>
              <option value="bonus">bonus</option>
              <option value="hampers">hampers</option>
            </select>
          </div>

          <div>
            <label class="text-xs text-slate-500">Cost poin</label>
            <input name="points_cost" type="number" min="0" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" required />
          </div>
        </div>

        <label class="flex items-center gap-2 text-sm">
          <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300" />
          Active
        </label>

        <div class="sticky bottom-0 bg-white pt-2 pb-1">
          <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-4">
            <button type="button" @click="openReward=false"
              class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 transition text-sm">Batal</button>
            <button type="submit"
              class="px-4 py-2 rounded-xl bg-slate-900 text-white hover:opacity-90 transition text-sm">Simpan</button>
          </div>
        </div>
      </form>
    </div>
  </div>

</div>
@endsection
