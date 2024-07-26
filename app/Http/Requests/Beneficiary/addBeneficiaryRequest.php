<?php

namespace App\Http\Requests\Beneficiary;

use Illuminate\Foundation\Http\FormRequest;


class addBeneficiaryRequest
{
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
            'b_id' => 'required',
            'first_name' => 'required|string|min:2',
            'last_name'=> 'required|string|min:2',
            'father_name'=> 'required|string|min:2',
            'mother_name'=> 'required|string|min:2',
            'living_status'=> 'required|string',
            'birth_date'=> 'required|date|before:today',
            'mobile_number'=> 'required|regex:/^09\d{8}$/',
            'birth_place'=> 'required|string',
            'marital_status'=> 'required|string',
            'educational_level'=> 'required|string',
            'profession'=> 'required|string',
            'previous_address'=> 'required|string',
            'current_address'=> 'required|string',
            'telephone_number'=> 'required|string',
            ];
    }
}
