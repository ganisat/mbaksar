<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerInteraction;
use Illuminate\Http\Request;

class InteractionController extends Controller
{
    public function index(Request $request)
    {
        $q = CustomerInteraction::query()->with('customer');

        // search (nama atau WA)
        if ($s = trim((string) $request->get('q', ''))) {
            $q->whereHas('customer', function ($c) use ($s) {
                $c->where('name', 'like', "%{$s}%")
                  ->orWhere('whatsapp', 'like', "%{$s}%");
            })->orWhere('complaint', 'like', "%{$s}%")
              ->orWhere('solution', 'like', "%{$s}%")
              ->orWhere('order_products', 'like', "%{$s}%");
        }

        // filter channel
        if ($ch = trim((string) $request->get('channel', ''))) {
            $q->where('channel', $ch);
        }

        // filter reminder (opsional)
        if ($rem = trim((string) $request->get('reminder', ''))) {
            if ($rem === 'due') {
                $q->whereNotNull('reminder_at')->where('reminder_done', false);
            } elseif ($rem === 'done') {
                $q->where('reminder_done', true);
            }
        }

        $interactions = $q->orderByDesc('interaction_at')->paginate(10)->withQueryString();

        $customers = Customer::query()->select('id', 'name', 'whatsapp')->orderBy('name')->get();

        $channels = ['WhatsApp', 'Call', 'Chat', 'Instagram', 'Shopee', 'Tiktok'];

        return view('pages.interactions.index', compact('interactions', 'customers', 'channels'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'interaction_at' => ['required', 'date'],
            'channel' => ['required', 'string', 'max:30'],

            'order_date' => ['nullable', 'date'],
            'order_products' => ['nullable', 'string', 'max:255'],

            'complaint' => ['nullable', 'string', 'max:255'],
            'solution' => ['nullable', 'string'],
            'handled_by' => ['nullable', 'string', 'max:120'],
            'internal_note' => ['nullable', 'string'],

            'reminder_at' => ['nullable', 'date'],
        ]);

        $data['reminder_done'] = false;

        CustomerInteraction::create($data);

        return redirect()
            ->route('interactions.index')
            ->with('success', 'Log interaksi berhasil ditambahkan.');
    }
}
