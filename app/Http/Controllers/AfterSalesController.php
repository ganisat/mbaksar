<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Customer;
use Illuminate\Http\Request;

class AfterSalesController extends Controller
{
  public function index(Request $request)
  {
    $q = Complaint::query()->with('customer');

    // search
    if ($s = trim((string) $request->get('q', ''))) {
      $q->where('case_id', 'like', "%{$s}%")
        ->orWhere('title', 'like', "%{$s}%")
        ->orWhere('description', 'like', "%{$s}%")
        ->orWhere('product', 'like', "%{$s}%")
        ->orWhereHas('customer', function ($c) use ($s) {
          $c->where('name', 'like', "%{$s}%")
            ->orWhere('whatsapp', 'like', "%{$s}%");
        });
    }

    // filter status
    if ($st = trim((string) $request->get('status', ''))) {
      $q->where('status', $st);
    }

    // filter kategori
    if ($cat = trim((string) $request->get('category', ''))) {
      $q->where('category', $cat);
    }

    // filter severity
    if ($sev = trim((string) $request->get('severity', ''))) {
      $q->where('severity', $sev);
    }

    $complaints = $q->orderByRaw("
        CASE status
          WHEN 'open' THEN 1
          WHEN 'proses' THEN 2
          WHEN 'selesai' THEN 3
          ELSE 9
        END
      ")
      ->orderByDesc('opened_at')
      ->paginate(10)
      ->withQueryString();

    // stats sederhana
    $stats = [
      'open' => Complaint::where('status', 'open')->count(),
      'proses' => Complaint::where('status', 'proses')->count(),
      'selesai_7d' => Complaint::where('status', 'selesai')->where('closed_at', '>=', now()->subDays(7))->count(),
      'by_category' => Complaint::selectRaw('category, COUNT(*) as c')->groupBy('category')->pluck('c', 'category'),
      'by_severity' => Complaint::selectRaw('severity, COUNT(*) as c')->groupBy('severity')->pluck('c', 'severity'),
    ];

    $customers = Customer::query()->select('id', 'name', 'whatsapp')->orderBy('name')->get();

    $categories = ['Produk', 'Pengiriman', 'Pelayanan CS', 'Harga', 'Ongkir'];
    $severities = ['ringan', 'sedang', 'berat'];

    return view('pages.aftersales.index', compact('complaints', 'stats', 'customers', 'categories', 'severities'));
  }

  public function store(Request $request)
  {
    $data = $request->validate([
      'customer_id' => ['required', 'exists:customers,id'],
      'category' => ['required', 'in:Produk,Pengiriman,Pelayanan CS,Harga,Ongkir'],
      'severity' => ['required', 'in:ringan,sedang,berat'],
      'status' => ['required', 'in:open,proses,selesai'],

      'product' => ['nullable', 'string', 'max:120'],
      'title' => ['nullable', 'string', 'max:120'],
      'description' => ['nullable', 'string'],
      'analysis' => ['nullable', 'string'],
      'handled_by' => ['nullable', 'string', 'max:120'],
    ]);

    // generate Case ID
    $next = (int) (Complaint::max('id') ?? 0) + 1;
    $data['case_id'] = 'C-' . str_pad((string) $next, 5, '0', STR_PAD_LEFT);

    $data['opened_at'] = now();

    if ($data['status'] === 'selesai') {
      $data['closed_at'] = now();
    }

    Complaint::create($data);

    return redirect()->route('aftersales.index')->with('success', 'Kasus komplain berhasil dibuat.');
  }

  public function setStatus(Complaint $complaint, Request $request)
  {
    $data = $request->validate([
      'status' => ['required', 'in:open,proses,selesai'],
    ]);

    $update = ['status' => $data['status']];

    if ($data['status'] === 'selesai') {
      $update['closed_at'] = now();
    } else {
      $update['closed_at'] = null;
    }

    $complaint->update($update);

    return redirect()->route('aftersales.index')->with('success', 'Status kasus diperbarui.');
  }
}
    