<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'from_account_id'  => ['required', 'integer', 'exists:accounts,id'],
            'to_account_id'    => ['required', 'integer', 'exists:accounts,id', 'different:from_account_id'],
            'amount'           => ['required', 'numeric', 'min:0.01'],
            'currency'         => ['required', 'string', 'size:3'],
            'idempotency_key'  => ['required', 'string', 'max:64'],   
        ];
    }

    public function messages(): array
    {
        return [
            'to_account_id.different' => 'Source and destination accounts must be different.',
            'amount.min'              => 'Transfer amount must be greater than zero.',
        ];
    }
}
