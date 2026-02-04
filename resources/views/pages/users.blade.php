@extends('layouts.app', [
  'title' => 'Users',
  'pageTitle' => 'Users',
  'pageSubtitle' => 'Kelola akun dan akses.'
])

@section('content')
  <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
    <div class="flex items-center justify-between">
      <div class="font-semibold">Daftar Users</div>
      <button class="px-3 py-2 rounded-xl bg-slate-900 text-white hover:opacity-90 transition">Tambah</button>
    </div>

    <div class="mt-4 text-sm text-slate-500">
      Placeholder halaman Users.
    </div>
  </div>
@endsection
