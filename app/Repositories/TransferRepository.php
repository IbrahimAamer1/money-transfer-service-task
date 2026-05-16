<?php

namespace App\Repositories;

use App\Enums\TransferStatus;
use App\Models\Transfer;
use App\Repositories\Contracts\TransferRepositoryInterface;

class TransferRepository implements TransferRepositoryInterface
{
    public function create(array $data): Transfer
    {
        return Transfer::create($data);
    }

    public function findByReference(string $reference): ?Transfer
    {
        return Transfer::with(['fromAccount', 'toAccount', 'transactions'])
            ->where('reference', $reference)
            ->first();
    }

    public function findByIdempotencyKey(string $key): ?Transfer
    {
        return Transfer::where('idempotency_key', $key)->first();
    }

    /**
     * Update the transfer lifecycle status.
     *
     * Called twice during a transfer:
     *   1. On success  → status = completed, failure_reason = null
     *   2. On failure  → status = failed,    failure_reason = exception message
     */
    public function updateStatus(Transfer $transfer, string $status, ?string $failureReason = null): void
    {
        $transfer->update([
            'status'         => $status,
            'failure_reason' => $failureReason,
        ]);
    }
}
