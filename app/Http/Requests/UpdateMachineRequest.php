<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateMachineRequest extends FormRequest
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
        $machine = $this->route('machine');

        return [
            'category_id' => ['required', 'integer', 'exists:machine_categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'code' => ['required', 'string', 'max:60', 'alpha_dash', 'unique:machines,code,'.($machine?->id ?? 'NULL')],
            'status' => ['required', 'string', 'in:available,in_use,offline,maintenance'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
