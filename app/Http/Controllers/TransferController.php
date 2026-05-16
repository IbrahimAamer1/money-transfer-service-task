<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientBalanceException;
use App\Exceptions\SameAccountTransferException;
use App\Http\Requests\TransferRequest;
use App\Http\Resources\TransferResource;
use App\Services\TransferService;
use Illuminate\Http\JsonResponse;
use Throwable;

class TransferController extends Controller
{
    public function __construct(
        private readonly TransferService $transferService,
    ) {}

    /**
     * POST /api/transfers
     *
     * Initiate a money transfer between two accounts.
     *
     * HTTP Responses:
     *   201 → Transfer completed successfully
     *   200 → Idempotent replay — transfer already processed (same idempotency_key)
     *   422 → Business rule violation (same account, insufficient balance, validation fail)
     *   500 → Unexpected server error
     */
    public function store(TransferRequest $request): JsonResponse
    {
        try {
            $transfer = $this->transferService->transfer(
                fromAccountId:  $request->integer('from_account_id'),
                toAccountId:    $request->integer('to_account_id'),
                amount:         (float) $request->input('amount'),
                currency:       $request->string('currency')->upper()->toString(),
                idempotencyKey: $request->string('idempotency_key')->toString(),
            );

            // If transfer was already processed (idempotency replay), return 200
            $statusCode = $transfer->wasRecentlyCreated ? 201 : 200;

            return response()->json(new TransferResource($transfer), $statusCode);

        } catch (SameAccountTransferException $e) {
            return response()->json(['message' => $e->getMessage()], 422);

        } catch (InsufficientBalanceException $e) {
            return response()->json(['message' => $e->getMessage()], 422);

        } catch (Throwable $e) {
            return response()->json(['message' => 'Transfer failed due to an unexpected error.'], 500);
        }
    }
}
