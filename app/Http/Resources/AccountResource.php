<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AccountResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'account_number' => $this->account_number,
            'currency'       => $this->currency,
            'balance'        => $this->balance,
            'is_active'      => $this->is_active,
            'created_at'     => $this->created_at,
        ];
    }
}
