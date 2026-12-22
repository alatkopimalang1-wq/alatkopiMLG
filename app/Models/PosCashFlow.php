<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PosCashFlow extends Model
{
    use HasFactory;

    public const PAYMENT_TUNAI = 'tunai';

    public const PAYMENT_REKENING = 'rekening';

    public const SOURCE_POS = 'pos';

    public const SOURCE_OWNER_ADMIN = 'owner_admin';

    public const CATEGORY_CASH_WITHDRAWAL = 'pengambilan_tunai';

    public const PAYMENT_LABELS = [
        self::PAYMENT_TUNAI => 'Tunai',
        self::PAYMENT_REKENING => 'Rekening',
    ];

    protected $fillable = [
        'user_id',
        'type',
        'source',
        'payment_method',
        'category',
        'amount',
        'description',
        'recorded_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'recorded_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePosOnly($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('source')->orWhere('source', '!=', self::SOURCE_OWNER_ADMIN);
        });
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->type === 'in' ? 'Pemasukan Kas' : 'Pengeluaran Kas';
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return self::PAYMENT_LABELS[$this->payment_method ?? self::PAYMENT_TUNAI] ?? 'Tunai';
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'modal_awal' => 'Modal Awal Kasir',
            'pendapatan_lain' => 'Pemasukan Lain-lain',
            'operasional' => 'Operasional Toko',
            'bahan_baku' => 'Bahan Baku / Tambahan',
            'kebersihan' => 'Kebersihan & Keperluan Toko',
            'transport' => 'Transport / Logistik',
            'gaji' => 'Upah & Gaji Kasir/Barista',
            'listrik_air' => 'Listrik, Air & Utilitas',
            'sewa' => 'Sewa Tempat / Ruko',
            'internet' => 'Internet & Telepon',
            'iklan_marketing' => 'Iklan & Marketing',
            'pajak_perizinan' => 'Pajak, Iuran & Perizinan',
            'pengambilan_tunai' => 'Transfer Tunai ke Rekening Non-Tunai',
            'lainnya' => 'Pengeluaran Lainnya',
            default => ucfirst(str_replace('_', ' ', (string) $this->category)),
        };
    }
}
