<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class TransactionFilterRequest extends PeriodFilterRequest
{
    public const STATUSES = ['pending', 'paid', 'expired', 'failed'];

    public const PURPOSES = ['initial', 'extension'];

    public function rules(): array
    {
        return [
            ...parent::rules(),
            'status' => ['nullable', 'string', Rule::in(self::STATUSES)],
            'purpose' => ['nullable', 'string', Rule::in(self::PURPOSES)],
            'machine_id' => ['nullable', 'integer', 'exists:machines,id'],
        ];
    }
}
