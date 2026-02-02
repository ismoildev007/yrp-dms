<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDebtRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'expression' => 'required|string|max:50',
            'description' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'expression.required' => 'Ifoda kiritish majburiy',
            'expression.max' => 'Ifoda 50 belgidan oshmasligi kerak',
            'description.max' => 'Izoh 500 belgidan oshmasligi kerak',
        ];
    }
}
