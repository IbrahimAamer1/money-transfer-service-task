<?php

namespace App\Models;

use App\Enums\TransferStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transfer extends Model
{
    protected $fillable = [
        'reference',
        'idempotency_key',
        'from_account_id',
        'to_account_id',
        'amount',
        'currency',
        'status',
        'failure_reason',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'status' => TransferStatus::class, // Cast to Enum — enforces valid states
        ];
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function fromAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'from_account_id');
    }

    public function toAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'to_account_id');
    }

    /**
     * A transfer always has exactly 2 transactions: 1 debit + 1 credit.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
