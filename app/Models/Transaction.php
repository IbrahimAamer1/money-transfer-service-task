<?php

namespace App\Models;

use App\Enums\TransactionType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    /**
     * Ledger entries are IMMUTABLE — we never update them.
     * If a correction is needed, a reversal transaction is created.
     * This is a fundamental accounting principle.
     */
    public $timestamps = false;

    protected $fillable = [
        'transfer_id',
        'account_id',
        'type',
        'amount',
        'balance_after',
    ];

    protected function casts(): array
    {
        return [
            'type'          => TransactionType::class, // Cast to Enum
            'amount'        => 'decimal:2',
            'balance_after' => 'decimal:2',
            'created_at'    => 'datetime',
        ];
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function transfer(): BelongsTo
    {
        return $this->belongsTo(Transfer::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }
}
