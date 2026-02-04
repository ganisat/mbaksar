<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $q = Customer::query();

        if ($s = trim((string) $request->get('q', ''))) {
            $q->where(function ($w) use ($s) {
                $w->where('name', 'like', "%{$s}%")
                  ->orWhere('whatsapp', 'like', "%{$s}%");
            });
        }

        if ($prov = trim((string) $request->get('province', ''))) $q->where('province', $prov);
        if ($city = trim((string) $request->get('city', ''))) $q->where('city', $city);
        if ($dist = trim((string) $request->get('district', ''))) $q->where('district', $dist);

        $customers = $q->latest()->paginate(10)->withQueryString();

        $filter = [
            'provinces' => Customer::query()->whereNotNull('province')->select('province')->distinct()->orderBy('province')->pluck('province'),
            'cities'    => Customer::query()->whereNotNull('city')->select('city')->distinct()->orderBy('city')->pluck('city'),
            'districts' => Customer::query()->whereNotNull('district')->select('district')->distinct()->orderBy('district')->pluck('district'),
        ];

        return view('pages.customers.index', compact('customers', 'filter'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:120'],
            'whatsapp' => ['nullable','string','max:30'],

            'address_full' => ['nullable','string','max:600'],
            'district' => ['nullable','string','max:120'],
            'city' => ['nullable','string','max:120'],
            'province' => ['nullable','string','max:120'],

            'age' => ['nullable','integer','min:1','max:120'],
            'weight' => ['nullable','integer','min:1','max:400'],
            'gender' => ['nullable','in:M,F'],
            'complaint' => ['nullable','string','max:255'],
        ]);

        if (!empty($data['whatsapp'])) {
            $data['whatsapp'] = preg_replace('/\s+/', '', $data['whatsapp']);
        }

        Customer::create($data);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer berhasil ditambahkan.');
    }

    public function show($id)
    {
        $customer = Customer::findOrFail($id);

        /**
         * Karena kamu belum pasti punya tabel order/transaksi,
         * kita kasih fallback variabel supaya show.blade tidak error.
         * Nanti kalau tabel order sudah ada, tinggal ganti hitungannya.
         */
        $firstChannel = '-';
        $productSummary = collect([]);
        $totalQty = 0;

        // Kalau customer punya kolom first_channel di DB, pakai itu
        if (isset($customer->first_channel) && $customer->first_channel) {
            $firstChannel = $customer->first_channel;
        }

        // Kalau customer punya kolom products_ever (string), kita jadikan ringkasan dummy
        if (isset($customer->products_ever) && $customer->products_ever) {
            $items = collect(explode(',', (string) $customer->products_ever))
                ->map(fn ($x) => trim($x))
                ->filter()
                ->values();

            $productSummary = $items->map(fn ($name) => (object)[
                'product' => $name,
                'qty' => 1,
            ]);

            $totalQty = $productSummary->count();
        }

        return view('pages.customers.show', compact(
            'customer',
            'firstChannel',
            'productSummary',
            'totalQty'
        ));
    }
}
