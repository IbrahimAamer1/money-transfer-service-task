<?php

namespace App\Repositories\Contracts;

use App\Models\Account;
use Illuminate\Database\Eloquent\Collection;

interface AccountRepositoryInterface
{
    public function create(array $data): Account;
    public function findById(int $id): ?Account;
    public function findByIdWithLock(int $id): ?Account;  // SELECT FOR UPDATE — race condition prevention
    public function updateBalance(Account $account, float $newBalance): void;
    public function getByUserId(int $userId): Collection;
}
