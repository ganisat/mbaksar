<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class SegmentController extends Controller
{
    public function index(Request $request)
    {
        $PRODUCTS = [
            'Gamamilk',
            'Gamamilk Premium',
            'Etacefit',
            'Pheno Body',
            'G’Nait',
            'Gymossa',
        ];

        $NEEDS = [
            'Nyeri sendi' => ['nyeri', 'sendi', 'asam urat', 'urat'],
            'Insomnia' => ['insomnia', 'susah tidur', 'tidur', 'begadang'],
            'BB berlebih/obesitas' => ['obes', 'obesitas', 'bb', 'berat', 'gemuk'],
            'Diabetes' => ['diabetes', 'gula', 'glukosa'],
            'Hipertensi' => ['hipertensi', 'tensi', 'darah tinggi'],
            'Asam urat' => ['asam urat', 'urat'],
        ];

        $q = Customer::query();

        // Search umum (nama/wa)
        if ($s = trim((string) $request->get('q', ''))) {
            $q->where(function ($w) use ($s) {
                $w->where('name', 'like', "%{$s}%")
                  ->orWhere('whatsapp', 'like', "%{$s}%");
            });
        }

        // Produk: cek string products_ever (kalau kolomnya ada)
        $product = trim((string) $request->get('product', ''));
        if ($product && Schema::hasColumn('customers', 'products_ever')) {
            $q->where('products_ever', 'like', '%' . $product . '%');
        }

        // Status customer: pakai customer_status atau status_customer (mana yang ada)
        $status = trim((string) $request->get('status', ''));
        if ($status) {
            if (Schema::hasColumn('customers', 'customer_status')) {
                // handle RO 1 dst: kalau status input "RO 1" dll, cari di ro_status_label atau ro (kalau ada)
                if (str_starts_with($status, 'RO')) {
                    if (Schema::hasColumn('customers', 'ro')) {
                        $roNum = (int) trim(str_replace('RO', '', $status));
                        if ($roNum > 0) $q->where('ro', $roNum);
                    } elseif (Schema::hasColumn('customers', 'ro_status_label')) {
                        $q->where('ro_status_label', 'like', '%' . $status . '%');
                    }
                } else {
                    $q->where('customer_status', $status);
                }
            } elseif (Schema::hasColumn('customers', 'status_customer')) {
                $q->where('status_customer', $status);
            }
        }

        // Total belanja bucket: pakai total_spent kalau ada (integer)
        $spend = trim((string) $request->get('spend', ''));
        if ($spend && Schema::hasColumn('customers', 'total_spent')) {
            if ($spend === 'High') {
                $q->where('total_spent', '>=', 268000);
            } elseif ($spend === 'Mid') {
                $q->whereBetween('total_spent', [151000, 267000]);
            } elseif ($spend === 'Low') {
                $q->whereBetween('total_spent', [60000, 150000]);
            }
        }

        // Lama tidak beli bucket: pakai last_purchase_at kalau ada, fallback updated_at
        $inactive = trim((string) $request->get('inactive', ''));
        $dateColumn = Schema::hasColumn('customers', 'last_purchase_at') ? 'last_purchase_at' : 'updated_at';

        if ($inactive) {
            // Warm 31-60, Cold 61-150, Dormant >151
            if ($inactive === 'Warm') {
                $q->whereBetween($dateColumn, [now()->subDays(60), now()->subDays(31)]);
            } elseif ($inactive === 'Cold') {
                $q->whereBetween($dateColumn, [now()->subDays(150), now()->subDays(61)]);
            } elseif ($inactive === 'Dormant') {
                $q->where($dateColumn, '<=', now()->subDays(151));
            }
        }

        // Keluhan/kebutuhan: pakai complaint (kalau ada)
        $need = trim((string) $request->get('need', ''));
        if ($need && Schema::hasColumn('customers', 'complaint')) {
            $keywords = $NEEDS[$need] ?? [];
            if (!empty($keywords)) {
                $q->where(function ($w) use ($keywords) {
                    foreach ($keywords as $kw) {
                        $w->orWhere('complaint', 'like', '%' . $kw . '%');
                    }
                });
            } else {
                $q->where('complaint', 'like', '%' . $need . '%');
            }
        }

        $customers = $q->latest()->paginate(10)->withQueryString();

        // Summary counts (untuk kartu statistik kecil)
        $summary = [
            'total' => (clone $q)->count(),
        ];

        return view('pages.segments.index', [
            'customers' => $customers,
            'summary' => $summary,
            'products' => $PRODUCTS,
            'needs' => array_keys($NEEDS),
        ]);
    }
}
