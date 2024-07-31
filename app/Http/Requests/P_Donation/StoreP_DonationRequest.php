<?php

namespace App\Http\Requests\P_Donation;

use Illuminate\Foundation\Http\FormRequest;

class StoreP_DonationRequest extends FormRequest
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
            'item' => 'required|string',
            'item_description' => 'required|string',
            'first_name' => 'required|string|min:4',
            'last_name'=> 'required|string|min:4',
            'address' => 'required|string',
            'date'=>'required|date',
            'phone_num'=> 'required|regex:/^09\d{8}$/',
        ];
    }
}
