@extends('layouts.app', [
  'title' => 'Program Loyalty',
  'pageTitle' => 'Program Loyalty',
  'pageSubtitle' => 'Kelola poin, tier membership, dan reward untuk customer.'
])

@section('content')
  <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
    <!-- Summary cards -->
    <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
      <div class="text-sm text-slate-500">Members</div>
      <div class="mt-1 text-2xl font-semibold tracking-tight">1.284</div>
      <div class="mt-2 text-xs text-slate-500">Total member terdaftar</div>
    </div>

    <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
      <div class="text-sm text-slate-500">Points Issued</div>
      <div class="mt-1 text-2xl font-semibold tracking-tight">98.420</div>
      <div class="mt-2 text-xs text-slate-500">7 hari terakhir</div>
    </div>

    <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
      <div class="text-sm text-slate-500">Redeem Rate</div>
      <div class="mt-1 text-2xl font-semibold tracking-tight">12.4%</div>
      <div class="mt-2 text-xs text-slate-500">Stabil</div>
    </div>

    <!-- Tier config -->
    <div class="xl:col-span-2 rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
          <div class="text-sm text-slate-500">Tier</div>
          <div class="font-semibold">Membership Levels</div>
        </div>
        <button class="px-3 py-2 rounded-xl bg-slate-900 text-white text-sm hover:opacity-90 transition">
          Tambah Tier
        </button>
      </div>

      <div class="mt-4 space-y-3">
        @foreach ([
          ['name'=>'Bronze','req'=>'0 - 999 pts','benefit'=>'Voucher kecil, akses promo'],
          ['name'=>'Silver','req'=>'1000 - 4999 pts','benefit'=>'Gratis ongkir, prioritas CS'],
          ['name'=>'Gold','req'=>'5000+ pts','benefit'=>'Diskon khusus, hadiah eksklusif'],
        ] as $t)
          <div class="rounded-2xl border border-slate-100 p-4 hover:bg-slate-50/60 transition">
            <div class="flex items-start justify-between gap-3">
              <div class="min-w-0">
                <div class="font-semibold truncate">{{ $t['name'] }}</div>
                <div class="text-sm text-slate-500">{{ $t['req'] }}</div>
                <div class="mt-1 text-sm text-slate-700">{{ $t['benefit'] }}</div>
              </div>
              <button class="px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 transition text-sm">
                Edit
              </button>
            </div>
          </div>
        @endforeach
      </div>
    </div>

    <!-- Rewards table -->
    <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-sm text-slate-500">Rewards</div>
          <div class="font-semibold">Daftar Reward</div>
        </div>
        <button class="px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 transition text-sm">
          Tambah
        </button>
      </div>

      <div class="mt-4 space-y-2">
        @foreach ([
          ['name'=>'Voucher Rp10k','pts'=>'500 pts'],
          ['name'=>'Gratis Ongkir','pts'=>'800 pts'],
          ['name'=>'Diskon 10%','pts'=>'1200 pts'],
        ] as $r)
          <div class="rounded-2xl border border-slate-100 p-3 hover:bg-slate-50/60 transition">
            <div class="font-medium">{{ $r['name'] }}</div>
            <div class="text-xs text-slate-500">{{ $r['pts'] }}</div>
          </div>
        @endforeach
      </div>
    </div>
  </div>
@endsection
