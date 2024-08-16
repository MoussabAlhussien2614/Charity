<?php

namespace App\Http\Requests\Warehouse\Food;

use Illuminate\Foundation\Http\FormRequest;

class TakeFoodRequest extends FormRequest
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
            'type' => 'required|in:رز,برغل,سكر,شاي,زيت,حبوب,حليب,معلبات,سيريلاك,other',
            'quantity' => 'required|numeric|min:0',
        ];
    }
}
