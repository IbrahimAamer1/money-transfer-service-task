<?php

namespace App\Services;

use App\Enums\TransactionType;
use App\Enums\TransferStatus;
use App\Exceptions\InsufficientBalanceException;
use App\Exceptions\SameAccountTransferException;
use App\Models\Transfer;
use App\Repositories\Contracts\AccountRepositoryInterface;
use App\Repositories\Contracts\TransferRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class TransferService
{
    public function __construct(
        private readonly AccountRepositoryInterface  $accountRepository,
        private readonly TransferRepositoryInterface $transferRepository,
    ) {}

    /**
     * Execute an atomic money transfer between two accounts.
     *
     * Flow:
     *  1. Guard: same-account check (business rule, no DB needed)
     *  2. Idempotency check: if this key was already processed, return the existing transfer
     *  3. Open DB transaction
     *  4. Lock both accounts with SELECT FOR UPDATE to prevent race conditions
     *  5. Guard: insufficient balance check
     *  6. Debit source, credit destination
     *  7. Create Transfer record (status = completed)
     *  8. Create 2 Transaction (ledger) entries: Debit + Credit
     *  9. Commit
     * 10. On any exception → rollback, record failed transfer, re-throw
     *
     * @throws SameAccountTransferException
     * @throws InsufficientBalanceException
     */
    public function transfer(
        int    $fromAccountId,
        int    $toAccountId,
        float  $amount,
        string $currency,
        string $idempotencyKey,
    ): Transfer {
        // ── Guard 1: Same-account transfer ──────────────────────────────────
        if ($fromAccountId === $toAccountId) {
            throw new SameAccountTransferException();
        }

        // ── Idempotency: return existing transfer if key was already used ───
        $existing = $this->transferRepository->findByIdempotencyKey($idempotencyKey);
        if ($existing) {
            return $existing;
        }

        // ── Create a pending transfer record before we start ────────────────
        // This lets us record FAILED transfers too (for audit purposes)
        $transfer = $this->transferRepository->create([
            'reference'       => (string) Str::uuid(),
            'idempotency_key' => $idempotencyKey,
            'from_account_id' => $fromAccountId,
            'to_account_id'   => $toAccountId,
            'amount'          => $amount,
            'currency'        => $currency,
            'status'          => TransferStatus::Pending,
        ]);

        try {
            DB::transaction(function () use ($transfer, $fromAccountId, $toAccountId, $amount) {

                // ── Step 4: Lock both accounts to prevent concurrent race conditions ──
                // lockForUpdate() issues SELECT … FOR UPDATE.
                // Any other transaction trying to lock these rows will wait here.
                // We lock the lower ID first to prevent deadlocks between two
                // concurrent transfers going in opposite directions.
                $firstId  = min($fromAccountId, $toAccountId);
                $secondId = max($fromAccountId, $toAccountId);

                $accountsById = collect([
                    $this->accountRepository->findByIdWithLock($firstId),
                    $this->accountRepository->findByIdWithLock($secondId),
                ])->keyBy('id');

                $source      = $accountsById[$fromAccountId];
                $destination = $accountsById[$toAccountId];

                // ── Step 5: Insufficient balance check ──────────────────────
                if ((float) $source->balance < $amount) {
                    throw new InsufficientBalanceException((float) $source->balance, $amount);
                }

                // ── Step 6: Update balances ──────────────────────────────────
                $newSourceBalance      = (float) $source->balance - $amount;
                $newDestinationBalance = (float) $destination->balance + $amount;

                $this->accountRepository->updateBalance($source, $newSourceBalance);
                $this->accountRepository->updateBalance($destination, $newDestinationBalance);

                // ── Step 7: Mark transfer as completed ───────────────────────
                $this->transferRepository->updateStatus($transfer, TransferStatus::Completed->value);

                // ── Step 8: Write double-entry ledger (2 immutable rows) ─────
                $transfer->transactions()->createMany([
                    [
                        'account_id'    => $source->id,
                        'type'          => TransactionType::Debit,
                        'amount'        => $amount,
                        'balance_after' => $newSourceBalance,
                    ],
                    [
                        'account_id'    => $destination->id,
                        'type'          => TransactionType::Credit,
                        'amount'        => $amount,
                        'balance_after' => $newDestinationBalance,
                    ],
                ]);
            });
        } catch (Throwable $e) {
            // ── Step 10: Rollback already happened (DB::transaction handles it)
            // Now mark the transfer record as failed for audit visibility
            $this->transferRepository->updateStatus(
                $transfer,
                TransferStatus::Failed->value,
                $e->getMessage(),
            );

            // Re-throw so the controller can return the correct HTTP response
            throw $e;
        }

        return $transfer->fresh(['transactions']);
    }
}
