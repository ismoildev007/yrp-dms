<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddDebtRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'amount.required' => 'Summa kiritish majburiy',
            'amount.numeric' => 'Summa raqam bo\'lishi kerak',
            'amount.min' => 'Summa 0 dan katta bo\'lishi kerak',
            'description.max' => 'Izoh 500 belgidan oshmasligi kerak',
        ];
    }
}
