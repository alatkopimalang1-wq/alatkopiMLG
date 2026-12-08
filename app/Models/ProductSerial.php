<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ProductSerial extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'warranty_started_at' => 'datetime',
        'warranty_expires_at' => 'datetime',
    ];

    public const STATUSES = [
        'in_stock' => 'Stok Tersedia',
        'sold' => 'Terjual / Aktif',
        'in_service' => 'Dalam Servis',
        'void' => 'Batal / Void',
    ];

    public const SOURCES = [
        'pos' => 'POS Kasir',
        'web' => 'Website Order',
        'manual' => 'Input Manual',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function claims(): HasMany
    {
        return $this->hasMany(WarrantyClaim::class)->latest('reported_at');
    }

    /**
     * Calculate warranty expiration timestamp from a warranty label (e.g. "1 minggu", "6 Bulan", "1 Tahun").
     */
    public static function resolveWarrantyExpiry(?string $warrantyLabel, CarbonInterface $startAt): ?Carbon
    {
        $label = strtolower(trim((string) $warrantyLabel));
        if ($label === '' || $label === 'tidak ada' || $label === 'none' || $label === '-') {
            return null;
        }

        $date = Carbon::instance($startAt)->copy();

        if (preg_match('/(\d+)\s*(hari|day|days)/i', $label, $m)) {
            return $date->addDays((int) $m[1]);
        }

        if (preg_match('/(\d+)\s*(minggu|week|weeks)/i', $label, $m)) {
            return $date->addWeeks((int) $m[1]);
        }

        if (preg_match('/(\d+)\s*(bulan|month|months)/i', $label, $m)) {
            return $date->addMonthsNoOverflow((int) $m[1]);
        }

        if (preg_match('/(\d+)\s*(tahun|year|years)/i', $label, $m)) {
            return $date->addYearsNoOverflow((int) $m[1]);
        }

        return null;
    }

    /**
     * Generate a unique store serial number when the product has no factory S/N.
     */
    public static function generateUniqueSerial(string $prefix = 'AKM'): string
    {
        $cleanPrefix = strtoupper(preg_replace('/[^A-Z0-9]/i', '', $prefix)) ?: 'AKM';
        $cleanPrefix = substr($cleanPrefix, 0, 6);

        do {
            $candidate = sprintf(
                '%s-%s-%s',
                $cleanPrefix,
                now()->format('ymd'),
                strtoupper(Str::random(5))
            );
        } while (static::where('serial_number', $candidate)->exists());

        return $candidate;
    }

    public function getWarrantyStatusAttribute(): string
    {
        if ($this->status === 'void') {
            return 'void';
        }

        if (! $this->warranty_expires_at) {
            return 'no_warranty';
        }

        return $this->warranty_expires_at->isFuture() ? 'active' : 'expired';
    }

    public function getIsWarrantyActiveAttribute(): bool
    {
        return $this->warranty_status === 'active';
    }

    public function getRemainingDaysAttribute(): int
    {
        if (! $this->warranty_expires_at || ! $this->warranty_expires_at->isFuture()) {
            return 0;
        }

        return (int) now()->startOfDay()->diffInDays($this->warranty_expires_at->copy()->startOfDay());
    }
}
