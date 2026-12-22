<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PosStoreClosing extends Model
{
    protected $fillable = [
        'user_id',
        'closing_date',
        'total_transactions',
        'items_sold',
        'gross_sales',
        'total_discount',
        'net_sales',
        'system_cash_sales',
        'system_non_cash_sales',
        'system_cash_out',
        'system_non_cash_out',
        'system_cash_taken',
        'system_expected_cash',
        'system_expected_non_cash',
        'actual_cash',
        'actual_non_cash',
        'cash_difference',
        'non_cash_difference',
        'payment_breakdown',
        'notes',
        'closed_at',
    ];

    protected $casts = [
        'closing_date' => 'date',
        'total_transactions' => 'integer',
        'items_sold' => 'integer',
        'gross_sales' => 'decimal:2',
        'total_discount' => 'decimal:2',
        'net_sales' => 'decimal:2',
        'system_cash_sales' => 'decimal:2',
        'system_non_cash_sales' => 'decimal:2',
        'system_cash_out' => 'decimal:2',
        'system_non_cash_out' => 'decimal:2',
        'system_cash_taken' => 'decimal:2',
        'system_expected_cash' => 'decimal:2',
        'system_expected_non_cash' => 'decimal:2',
        'actual_cash' => 'decimal:2',
        'actual_non_cash' => 'decimal:2',
        'cash_difference' => 'decimal:2',
        'non_cash_difference' => 'decimal:2',
        'payment_breakdown' => 'array',
        'closed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
