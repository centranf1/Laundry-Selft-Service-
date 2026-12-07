<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePricingRuleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'machine_id' => ['nullable', 'integer', 'exists:machines,id', 'prohibited_with:category_id'],
            'category_id' => ['nullable', 'integer', 'exists:machine_categories,id', 'prohibited_with:machine_id'],
            'minimum_amount' => ['required', 'integer', 'min:1'],
            'maximum_amount' => ['required', 'integer', 'gte:minimum_amount'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'priority' => ['required', 'integer', 'min:1'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
