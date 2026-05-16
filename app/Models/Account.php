<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Account extends Model
{
    protected $fillable = [
        'user_id',
        'account_number',
        'currency',
        'balance',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'balance'   => 'decimal:2', // Always returned as string with 2 decimal places — safe for money
            'is_active' => 'boolean',
        ];
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    /**
     * An account belongs to exactly one user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * All transfers where this account is the sender.
     */
    public function outgoingTransfers(): HasMany
    {
        return $this->hasMany(Transfer::class, 'from_account_id');
    }

    /**
     * All transfers where this account is the recipient.
     */
    public function incomingTransfers(): HasMany
    {
        return $this->hasMany(Transfer::class, 'to_account_id');
    }

    /**
     * Full ledger history for this account (both debits and credits).
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
