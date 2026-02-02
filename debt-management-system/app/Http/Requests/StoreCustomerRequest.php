<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:customers,phone',
            'initial_debt' => 'nullable|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Ism kiritish majburiy',
            'name.max' => 'Ism 255 belgidan oshmasligi kerak',
            'phone.required' => 'Telefon raqam kiritish majburiy',
            'phone.unique' => 'Bu telefon raqam allaqachon mavjud',
            'initial_debt.numeric' => 'Qarz raqam bo\'lishi kerak',
            'initial_debt.min' => 'Qarz manfiy bo\'lishi mumkin emas',
        ];
    }
}
