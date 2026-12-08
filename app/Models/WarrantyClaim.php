<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class WarrantyClaim extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'reported_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public const STATUSES = [
        'received' => 'Diterima',
        'diagnosing' => 'Dicek Teknisi',
        'repairing' => 'Proses Servis',
        'completed' => 'Selesai',
        'rejected' => 'Ditolak',
    ];

    protected static function booted(): void
    {
        static::creating(function (WarrantyClaim $claim) {
            if (empty($claim->claim_number)) {
                $claim->claim_number = static::generateClaimNumber();
            }
            if (empty($claim->reported_at)) {
                $claim->reported_at = now();
            }
        });

        static::saved(function (WarrantyClaim $claim) {
            $serial = $claim->productSerial;
            if (! $serial || $serial->status === 'void') {
                return;
            }

            if (in_array($claim->status, ['received', 'diagnosing', 'repairing'], true)) {
                if ($serial->status !== 'in_service') {
                    $serial->updateQuietly(['status' => 'in_service']);
                }
            } elseif (in_array($claim->status, ['completed', 'rejected'], true)) {
                $hasOpenClaims = $serial->claims()
                    ->whereKeyNot($claim->id)
                    ->whereIn('status', ['received', 'diagnosing', 'repairing'])
                    ->exists();
                if (! $hasOpenClaims && $serial->status === 'in_service') {
                    $serial->updateQuietly(['status' => 'sold']);
                }
            }
        });
    }

    public static function generateClaimNumber(): string
    {
        do {
            $candidate = 'CLM-' . now()->format('ymd') . '-' . strtoupper(Str::random(4));
        } while (static::where('claim_number', $candidate)->exists());

        return $candidate;
    }

    public function productSerial(): BelongsTo
    {
        return $this->belongsTo(ProductSerial::class);
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
