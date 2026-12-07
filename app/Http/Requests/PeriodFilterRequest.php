<?php

namespace App\Http\Requests;

use Carbon\CarbonImmutable;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class PeriodFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $from = $this->input('from');
            if ($from
                && ! $this->input('to')
                && ! $validator->errors()->has('from')
                && CarbonImmutable::parse($from)->isAfter(CarbonImmutable::today())) {
                $validator->errors()->add('to', 'Tanggal akhir diperlukan untuk periode yang dimulai di masa depan.');
            }
        });
    }

    public function period(): array
    {
        $filters = $this->validated();
        $today = CarbonImmutable::now();
        $to = isset($filters['to']) ? CarbonImmutable::parse($filters['to']) : $today;
        $from = isset($filters['from'])
            ? CarbonImmutable::parse($filters['from'])
            : (isset($filters['to']) ? $to->startOfMonth() : $today->startOfMonth());

        return [
            $from->startOfDay(),
            $to->endOfDay(),
        ];
    }
}
