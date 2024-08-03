<?php

namespace App\Http\Requests\P_Donation;

use Illuminate\Foundation\Http\FormRequest;

class UpdateP_DonationRequest extends FormRequest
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
            'category_id'=> 'Integer',
            'first_name' => 'string|min:4',
            'last_name'=> 'string|min:4',
            'address' => 'string',
            'date'=>'date',
            'phone_num'=> 'regex:/^09\d{8}$/',
        ];
    }
}
