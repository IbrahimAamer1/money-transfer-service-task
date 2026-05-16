<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateAccountRequest;
use App\Http\Resources\AccountResource;
use App\Http\Resources\TransactionResource;
use App\Models\Account;
use App\Repositories\Contracts\AccountRepositoryInterface;
use Illuminate\Http\JsonResponse;

class AccountController extends Controller
{
    public function __construct(
        private readonly AccountRepositoryInterface $accountRepository,
    ) {}

    public function store(CreateAccountRequest $request): JsonResponse
    {
        $account = $this->accountRepository->create($request->validated());

        return response()->json(new AccountResource($account), 201);
    }

    public function transactions(Account $account): JsonResponse
    {
        return response()->json(
            TransactionResource::collection(
                $account->transactions()->with('transfer')->latest('created_at')->get()
            )
        );
    }
}
