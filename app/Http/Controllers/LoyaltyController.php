<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\LoyaltyLedger;
use App\Models\LoyaltyPoint;
use App\Models\LoyaltyRedemption;
use App\Models\LoyaltyReward;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class LoyaltyController extends Controller
{
  /**
   * RULE poin sesuai tabel kamu
   */
  private function pointsFromAmount(int $amount): int
  {
    if ($amount >= 500000) return 600; // >500k
    if ($amount >= 400000) return 400;
    if ($amount >= 350000) return 350;
    if ($amount >= 300000) return 300;
    if ($amount >= 250000) return 250;
    if ($amount >= 200000) return 200;
    if ($amount >= 150000) return 150;

    return 0;
  }

  /**
   * Kalkulasi ulang poin customer dari order yang ada.
   * Catatan: ini versi sederhana. Kalau mau lebih strict, pakai ledger saja.
   */
  private function recalcCustomer(Customer $customer): void
  {
    // pastikan punya row loyalty_points
    $lp = LoyaltyPoint::firstOrCreate(
      ['customer_id' => $customer->id],
      ['points_balance' => 0]
    );

    // expiry rule: poin hangus jika > 6 bulan tidak diklaim
    // definisi: patokannya last_redeemed_at jika ada, kalau tidak pakai last_earned_at
    $anchor = $lp->last_redeemed_at ?: $lp->last_earned_at;
    if ($anchor && Carbon::parse($anchor)->addMonths(6)->isPast()) {
      // expire all
      if ($lp->points_balance > 0) {
        LoyaltyLedger::create([
          'customer_id' => $customer->id,
          'type' => 'expire',
          'points' => -1 * (int) $lp->points_balance,
          'note' => 'Poin hangus karena > 6 bulan tidak diklaim',
        ]);
      }

      $lp->update([
        'points_balance' => 0,
        'expires_at' => now()->addMonths(6),
      ]);
    }
  }

  public function index(Request $request)
  {
    // list customer + poin
    $customers = Customer::query()
      ->select('id', 'name', 'whatsapp')
      ->with(['orders' => function ($q) {
        $q->select('id', 'customer_id', 'total_amount', 'purchased_at');
      }])
      ->orderBy('name')
      ->get();

    // attach points data
    $pointsMap = LoyaltyPoint::query()->get()->keyBy('customer_id');

    // summary stats
    $members = LoyaltyPoint::count();
    $issued7d = LoyaltyLedger::where('type', 'earn')->where('created_at', '>=', now()->subDays(7))->sum('points');
    $redeemed7d = abs((int) LoyaltyLedger::where('type', 'redeem')->where('created_at', '>=', now()->subDays(7))->sum('points'));
    $redeemRate = $issued7d > 0 ? round(($redeemed7d / $issued7d) * 100, 1) : 0;

    $rewards = LoyaltyReward::query()->orderBy('points_cost')->get();

    // history redeem terbaru
    $redemptions = LoyaltyRedemption::with(['customer','reward'])
      ->latest()
      ->limit(10)
      ->get();

    return view('pages.loyalty.index', compact(
      'customers',
      'pointsMap',
      'members',
      'issued7d',
      'redeemRate',
      'rewards',
      'redemptions'
    ));
  }

  /**
   * Recalc points from orders (manual tombol)
   */
  public function recalc(Request $request)
  {
    $customers = Customer::query()->with('orders')->get();

    DB::transaction(function () use ($customers) {
      foreach ($customers as $c) {
        $lp = LoyaltyPoint::firstOrCreate(['customer_id' => $c->id], ['points_balance' => 0]);

        // expire check
        $this->recalcCustomer($c);

        // hitung earn points dari order terakhir 30 hari (biar aman demo).
        // kalau mau full, hilangkan whereDate.
        $orders = $c->orders;

        $earned = 0;
        $latestEarn = null;

        foreach ($orders as $o) {
          $amt = (int) ($o->total_amount ?? 0);
          $p = $this->pointsFromAmount($amt);
          if ($p <= 0) continue;

          $earned += $p;
          $latestEarn = $o->purchased_at ? Carbon::parse($o->purchased_at) : $latestEarn;
        }

        // untuk demo: set balance = earned - redeemed (dari ledger)
        $redeemed = abs((int) LoyaltyLedger::where('customer_id', $c->id)->where('type', 'redeem')->sum('points'));
        $expired  = abs((int) LoyaltyLedger::where('customer_id', $c->id)->where('type', 'expire')->sum('points'));

        $balance = max(0, $earned - $redeemed - $expired);

        $lp->update([
          'points_balance' => $balance,
          'last_earned_at' => $latestEarn ?: $lp->last_earned_at,
          'expires_at' => now()->addMonths(6),
        ]);
      }
    });

    return redirect()->route('loyalty.index')->with('success', 'Recalc poin selesai.');
  }

  /**
   * CS redeem / hapus poin ketika customer klaim hadiah
   */
  public function redeem(Request $request)
  {
    $data = $request->validate([
      'customer_id' => ['required','exists:customers,id'],
      'reward_id' => ['required','exists:loyalty_rewards,id'],
      'handled_by' => ['nullable','string','max:120'],
      'note' => ['nullable','string','max:255'],
    ]);

    $reward = LoyaltyReward::findOrFail($data['reward_id']);
    $lp = LoyaltyPoint::firstOrCreate(['customer_id' => $data['customer_id']], ['points_balance' => 0]);

    $cost = (int) $reward->points_cost;

    if ($cost > $lp->points_balance) {
      return redirect()->route('loyalty.index')->with('error', 'Poin tidak cukup untuk redeem reward ini.');
    }

    DB::transaction(function () use ($data, $reward, $lp, $cost) {
      // ledger redeem (minus)
      LoyaltyLedger::create([
        'customer_id' => $data['customer_id'],
        'type' => 'redeem',
        'points' => -1 * $cost,
        'note' => $data['note'] ?: ('Redeem reward: ' . $reward->name),
        'handled_by' => $data['handled_by'] ?? null,
      ]);

      // history hadiah dibeli
      LoyaltyRedemption::create([
        'customer_id' => $data['customer_id'],
        'reward_id' => $reward->id,
        'points_used' => $cost,
        'handled_by' => $data['handled_by'] ?? null,
        'note' => $data['note'] ?? null,
      ]);

      // update balance + expiry anchor (klaim reset 6 bulan)
      $lp->update([
        'points_balance' => max(0, (int)$lp->points_balance - $cost),
        'last_redeemed_at' => now(),
        'expires_at' => now()->addMonths(6),
      ]);
    });

    return redirect()->route('loyalty.index')->with('success', 'Redeem berhasil, poin terpotong.');
  }

  public function rewardStore(Request $request)
  {
    $data = $request->validate([
      'name' => ['required','string','max:120'],
      'category' => ['required','in:reguler,eksklusif,bonus,hampers'],
      'points_cost' => ['required','integer','min:0','max:1000000'],
      'is_active' => ['nullable'],
    ]);

    $data['is_active'] = (bool) ($request->get('is_active', true));

    LoyaltyReward::create($data);

    return redirect()->route('loyalty.index')->with('success', 'Reward berhasil ditambahkan.');
  }
}
