<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransferResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'reference'      => $this->reference,          // UUID — public-facing identifier
            'amount'         => $this->amount,
            'currency'       => $this->currency,
            'status'         => $this->status,             // pending | completed | failed
            'failure_reason' => $this->failure_reason,     // null unless failed
            'from_account'   => new AccountResource($this->whenLoaded('fromAccount')),
            'to_account'     => new AccountResource($this->whenLoaded('toAccount')),
            'transactions'   => TransactionResource::collection($this->whenLoaded('transactions')),
            'created_at'     => $this->created_at,
        ];
    }
}
