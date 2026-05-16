<?php

namespace App\Repositories\Contracts;

use App\Models\Transfer;

interface TransferRepositoryInterface
{
    public function create(array $data): Transfer;
    public function findByReference(string $reference): ?Transfer;
    public function findByIdempotencyKey(string $key): ?Transfer;
    public function updateStatus(Transfer $transfer, string $status, ?string $failureReason = null): void;
}
