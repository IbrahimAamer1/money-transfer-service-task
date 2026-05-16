<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'type'          => $this->type,                // 'debit' or 'credit'
            'amount'        => $this->amount,
            'balance_after' => $this->balance_after,       // Balance snapshot after this entry
            'transfer_reference' => $this->whenLoaded(
                'transfer',
                fn () => $this->transfer->reference        // UUID — traceable back to the transfer
            ),
            'created_at'    => $this->created_at,
        ];
    }
}
