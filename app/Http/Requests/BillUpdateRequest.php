<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BillUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'value_to_pay' => 'sometimes|numeric|min:1',
            'expiration_date' => 'sometimes|date',
            'is_paid' => 'sometimes|boolean',
            'category' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ];
    }
}
