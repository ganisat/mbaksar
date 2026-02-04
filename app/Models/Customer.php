<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'whatsapp',
        'address_full',
        'district',   // kecamatan
        'city',       // kabupaten/kota
        'province',
        'age',
        'weight',     // kg
        'gender',     // M / F
        'complaint',  // keluhan singkat
    ];

    protected $casts = [
        'age' => 'integer',
        'weight' => 'integer',
        // jika suatu saat kamu simpan tanggal di kolom customers, bisa tambahkan di sini
        // 'created_at' => 'datetime',
        // 'updated_at' => 'datetime',
    ];

    // ─────────────────────────────────────────────
    // Relations
    // ─────────────────────────────────────────────

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    // ✅ Timeline / Riwayat Interaksi Customer
    public function interactions(): HasMany
    {
        return $this->hasMany(CustomerInteraction::class, 'customer_id');
    }

    // order pertama (berdasarkan purchased_at)
    public function firstOrder(): HasOne
    {
        return $this->hasOne(Order::class)->oldestOfMany('purchased_at');
    }

    // order terakhir (berdasarkan purchased_at)
    public function lastOrder(): HasOne
    {
        return $this->hasOne(Order::class)->latestOfMany('purchased_at');
    }

    // ─────────────────────────────────────────────
    // Computed / Accessors
    // ─────────────────────────────────────────────

    /**
     * RO (Repeat Order) = jumlah transaksi/order.
     * Gunakan orders_count kalau sudah eager load withCount('orders') agar hemat query.
     */
    public function getRoAttribute(): int
    {
        if (array_key_exists('orders_count', $this->attributes) || isset($this->orders_count)) {
            return (int) $this->orders_count;
        }

        return (int) $this->orders()->count();
    }

    /**
     * Tanggal pembelian pertama (nullable)
     */
    public function getFirstPurchaseAtAttribute(): ?Carbon
    {
        $d = $this->firstOrder?->purchased_at;
        return $d ? Carbon::parse($d) : null;
    }

    /**
     * Tanggal pembelian terakhir (nullable)
     */
    public function getLastPurchaseAtAttribute(): ?Carbon
    {
        $d = $this->lastOrder?->purchased_at;
        return $d ? Carbon::parse($d) : null;
    }

    /**
     * Channel pembelian pertama (Meta/Snack/Shopee/Tiktok/Other)
     */
    public function getFirstChannelAttribute(): string
    {
        return $this->firstOrder?->channel ?: '-';
    }

    /**
     * Hari sejak pembelian terakhir (null jika belum pernah beli)
     */
    public function getDaysSinceLastPurchaseAttribute(): ?int
    {
        // gunakan accessor last_purchase_at (di bawah), bukan kolom mentah
        $last = $this->last_purchase_at;
        if (!$last) return null;

        return Carbon::parse($last)->diffInDays(now());
    }

    /**
     * Alias agar $this->last_purchase_at tersedia walau tidak ada kolom di tabel customers.
     * Ini akan membaca dari lastOrder.purchased_at.
     */
    public function getLastPurchaseAtAttributeForReal(): ?Carbon
    {
        // NOTE: method ini tidak dipakai Laravel.
        // Ini hanya dokumentasi. Yang dipakai Laravel adalah getLastPurchaseAtAttribute() di atas.
        return $this->getLastPurchaseAtAttribute();
    }

    /**
     * Status Customer (New / Active / Warm / Cold / Dormant)
     * - Active: 0-30 hari terakhir
     * - Warm: 31-60
     * - Cold: 61-150
     * - Dormant: >=151
     */
    public function getCustomerStatusAttribute(): string
    {
        // Belum ada transaksi sama sekali
        if (!$this->lastOrder) return 'New';

        $days = $this->days_since_last_purchase;

        if ($days === null) return 'New';
        if ($days <= 30) return 'Active';
        if ($days <= 60) return 'Warm';
        if ($days <= 150) return 'Cold';

        return 'Dormant';
    }

    /**
     * Label gabungan "RO 3 Warm"
     */
    public function getRoStatusLabelAttribute(): string
    {
        return 'RO ' . $this->ro . ' ' . $this->customer_status;
    }

    /**
     * Total nilai pembelian (CLV sederhana) = sum total_amount.
     * Jika kamu sudah eager load withSum('orders as total_spent', 'total_amount')
     * maka akan pakai total_spent biar hemat query.
     */
    public function getClvAttribute(): int
    {
        if (array_key_exists('total_spent', $this->attributes) || isset($this->total_spent)) {
            return (int) ($this->total_spent ?? 0);
        }

        return (int) $this->orders()->sum('total_amount');
    }

    /**
     * Frekuensi pembelian (hari rata-rata antar order).
     * Return null kalau order < 2.
     */
    public function getPurchaseFrequencyDaysAttribute(): ?int
    {
        $orders = $this->relationLoaded('orders')
            ? $this->orders->sortBy('purchased_at')->values()
            : $this->orders()->orderBy('purchased_at')->get();

        if ($orders->count() < 2) return null;

        $first = Carbon::parse($orders->first()->purchased_at);
        $last  = Carbon::parse($orders->last()->purchased_at);

        $spanDays = max(1, $first->diffInDays($last));
        $intervalCount = $orders->count() - 1;

        return (int) round($spanDays / $intervalCount);
    }

    /**
     * Produk yang pernah dibeli (distinct product_name).
     * Butuh orders.items di-load agar hemat query.
     */
    public function getProductsEverBoughtAttribute(): array
    {
        $orders = $this->relationLoaded('orders')
            ? $this->orders
            : $this->orders()->with('items')->get();

        $names = $orders
            ->flatMap(fn ($o) => $o->items)
            ->pluck('product_name')
            ->filter()
            ->unique()
            ->values()
            ->all();

        return $names;
    }

    /**
     * Total qty produk yang pernah dibeli (sum qty semua item).
     */
    public function getTotalProductsBoughtQtyAttribute(): int
    {
        $orders = $this->relationLoaded('orders')
            ? $this->orders
            : $this->orders()->with('items')->get();

        return (int) $orders->flatMap(fn ($o) => $o->items)->sum('qty');
    }

    /**
     * Estimasi produk habis:
     * - Ambil lastOrder items
     * - untuk tiap item, kalau product punya estimated_days_to_finish, maka:
     *   purchased_at + estimated_days_to_finish
     * Return array estimasi tanggal habis per produk.
     */
    public function getEstimatedProductsFinishAttribute(): array
    {
        $last = $this->relationLoaded('lastOrder')
            ? $this->lastOrder
            : $this->lastOrder()->with('items.product')->first();

        if (!$last) return [];

        $purchasedAt = Carbon::parse($last->purchased_at);

        $items = $last->relationLoaded('items')
            ? $last->items
            : $last->items()->with('product')->get();

        $out = [];

        foreach ($items as $it) {
            $days = $it->product?->estimated_days_to_finish;

            if (!$days) continue;

            $out[] = [
                'product' => $it->product_name,
                'qty' => (int) $it->qty,
                'estimated_finish_at' => $purchasedAt->copy()->addDays((int) $days)->toDateString(),
                'estimated_days' => (int) $days,
            ];
        }

        return $out;
    }
}
