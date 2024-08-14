<?php

namespace App\Http\Requests\Support;

use Illuminate\Foundation\Http\FormRequest;

class SupportRequest extends FormRequest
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
        'category_id'=> 'required|Integer',
        'first_name' => 'required|string|min:2',
        'last_name'=> 'required|string|min:2',
        'phone_num'=> 'required|regex:/^09\d{8}$/',
        'item'=> 'required|string',
        'item_details'=> 'required|string',
        'address'=> 'required|string',
        'start_date'=>'required|date',
        'end_date'=>'required|date|after_or_equal:start_date',
        ];
    }
}
