<?php

namespace App\Repositories;

use App\Models\Account;
use App\Repositories\Contracts\AccountRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class AccountRepository implements AccountRepositoryInterface
{
    public function create(array $data): Account
    {
        $data['account_number'] ??= $this->generateAccountNumber();

        return Account::create($data);
    }

    public function findById(int $id): ?Account
    {
        return Account::find($id);
    }

    public function findByIdWithLock(int $id): ?Account
    {
        return Account::lockForUpdate()->find($id);
    }

    public function updateBalance(Account $account, float $newBalance): void
    {
        $account->update(['balance' => $newBalance]);
    }

    public function getByUserId(int $userId): Collection
    {
        return Account::where('user_id', $userId)->get();
    }

    private function generateAccountNumber(): string
    {
        $nextId = (Account::max('id') ?? 0) + 1;

        return 'ACC-'.str_pad((string) $nextId, 8, '0', STR_PAD_LEFT);
    }
}
