<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PosMoneyExchange extends Model
{
    use HasFactory;

    public const DIRECTION_TUNAI_TO_QRIS = 'tunai_to_qris';

    public const DIRECTION_QRIS_TO_TUNAI = 'qris_to_tunai';

    public const DIRECTION_LABELS = [
        self::DIRECTION_TUNAI_TO_QRIS => 'Tunai (-) → QRIS (+)',
        self::DIRECTION_QRIS_TO_TUNAI => 'QRIS (-) → Tunai (+)',
    ];

    protected $fillable = [
        'user_id',
        'direction',
        'amount',
        'notes',
        'exchanged_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'exchanged_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getDirectionLabelAttribute(): string
    {
        return self::DIRECTION_LABELS[$this->direction] ?? $this->direction;
    }
}
