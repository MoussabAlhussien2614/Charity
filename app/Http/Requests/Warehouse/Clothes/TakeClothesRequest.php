<?php

namespace App\Http\Requests\WareHouse\Clothes;

use Illuminate\Foundation\Http\FormRequest;

class TakeClothesRequest extends FormRequest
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
            'season' => 'required|in:Summer,Winter',
            'gender' => 'required|in:male,female',
            'size' => 'required|in:old,kids',
            'quantity' => 'required|numeric|min:0',
        ];
    }
}
