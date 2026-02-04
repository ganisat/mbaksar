<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Followup;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class FollowupController extends Controller
{
  public function index(Request $request)
  {
    $q = Followup::query()->with('customer');

    // search: customer name/wa + note
    if ($s = trim((string) $request->get('q', ''))) {
      $q->whereHas('customer', function ($c) use ($s) {
        $c->where('name', 'like', "%{$s}%")
          ->orWhere('whatsapp', 'like', "%{$s}%");
      })->orWhere('note', 'like', "%{$s}%");
    }

    // filter status
    $status = trim((string) $request->get('status', ''));
    if ($status) {
      if ($status === 'overdue') {
        $q->where('status', '!=', 'done')
          ->where('scheduled_at', '<', now());
      } else {
        $q->where('status', $status);
      }
    }

    $followups = $q->orderBy('status')
      ->orderBy('scheduled_at')
      ->paginate(10)
      ->withQueryString();

    $customers = Customer::query()->select('id', 'name', 'whatsapp')->orderBy('name')->get();

    return view('pages.followups.index', compact('followups', 'customers'));
  }

  public function store(Request $request)
  {
    $data = $request->validate([
      'customer_id' => ['required', 'exists:customers,id'],
      'type' => ['required', 'in:Follow Up,Reminder,After Sales'],
      'scheduled_at' => ['required', 'date'],
      'note' => ['nullable', 'string'],
    ]);

    // status default pending
    $data['status'] = 'pending';

    Followup::create($data);

    return redirect()->route('followups.index')->with('success', 'Reminder berhasil dibuat.');
  }

  public function done(Followup $followup)
  {
    $followup->update([
      'status' => 'done',
      'done_at' => now(),
    ]);

    return redirect()->route('followups.index')->with('success', 'Follow up ditandai selesai.');
  }

  /**
   * Generate otomatis dari customer lama tidak beli:
   * - Warm (31-60): jadwalkan +1 hari
   * - Cold (61-150): jadwalkan +1 hari
   * - Dormant (151+): jadwalkan +1 hari
   *
   * Anti duplikat: cek apakah sudah ada followup pending dalam 7 hari ke depan untuk customer tsb.
   */
  public function generateAuto(Request $request)
  {
    $minStatus = $request->get('min', 'Warm'); // Warm|Cold|Dormant

    $customers = Customer::query()->with('lastOrder')->get();

    $created = 0;

    foreach ($customers as $c) {
      // pakai accessor yang kamu sudah punya: days_since_last_purchase
      $days = $c->days_since_last_purchase;

      if ($days === null) continue;

      $bucket = null;
      if ($days >= 31 && $days <= 60) $bucket = 'Warm';
      if ($days >= 61 && $days <= 150) $bucket = 'Cold';
      if ($days >= 151) $bucket = 'Dormant';

      if (!$bucket) continue;

      // apply min filter
      if ($minStatus === 'Cold' && $bucket === 'Warm') continue;
      if ($minStatus === 'Dormant' && in_array($bucket, ['Warm','Cold'], true)) continue;

      // anti duplikat
      $exists = Followup::query()
        ->where('customer_id', $c->id)
        ->where('status', '!=', 'done')
        ->whereBetween('scheduled_at', [now()->subDays(1), now()->addDays(7)])
        ->exists();

      if ($exists) continue;

      Followup::create([
        'customer_id' => $c->id,
        'type' => 'Follow Up',
        'status' => 'followup',
        'scheduled_at' => now()->addDay()->setTime(10, 0),
        'note' => "Auto follow up karena status {$bucket} ({$days} hari tidak beli).",
      ]);

      $created++;
    }

    return redirect()->route('followups.index')->with('success', "Auto reminder dibuat: {$created} item.");
  }
}
