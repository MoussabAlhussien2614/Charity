<?php

namespace App\Http\Requests\Beneficiary;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBeneficiaryRequest extends FormRequest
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
            'first_name' => 'string|min:2',
            'last_name' => 'string|min:2',
            'father_name' => 'string|min:2',
            'mother_name' => 'string|min:2',
            'living_status' => 'string',
            'birth_date' => 'date|before:today',
            'mobile_number' => 'regex:/^09\d{8}$/',
            'birth_place' => 'string',
            'marital_status' => 'string',
            'educational_level' => 'string',
            'profession' => 'string',
            'previous_address' => 'string',
            'current_address' => 'string',
            'telephone_number' => 'string',
            'partner_name' => 'string',
            'partner_father_name' => 'string',
            'partner_mother_name' => 'string',
            'partner_birth_date' => 'date',
            'partner_birth_place' => 'string',
            'family_members_number' => 'integer',
            'males_number' => 'integer',
            'female_number' => 'integer',
            'family_provider_name' => 'string',
            'family_provider_identity' => 'string',
            'people_count_on_fp' => 'integer',
            'under18' => 'integer',
            'above18' => 'integer',
            'above60' => 'integer',
            'special_needs' => 'string',
            'special_needs_situation' => 'string',
            'relatives_at_home' => 'string',
            'children' => 'array',
            'children.*.name' => 'string',
            'children.*.c_birth_date' => 'date',
            'children.*.c_birth_place' => 'string',
            'children.*.educational_status' => 'string',
            'income' => 'string',
            'income_source' => 'string',
            'additional_details' => 'string',
            'status' => 'string',
            'rent' => 'string',
            'rooms_num' => 'integer',
            'house_situation' => 'string',
            'aid_suggested' => [ 'array', 'min:1', 'max:4'], // ALI AND MOUSAAB change the max = 4 if you added a now type of aid !!
            'aid_suggested.*' => [ Rule::in(['food', 'clothes', 'money', 'medicine'])],
            'report_author'=> 'string',
            'team' => 'array',
            'visit_starting_date'=> 'string',
            'visit_ending_date'=> 'string',
            'visit_period'=> 'string',
            'day' => 'string',
            'date' => 'date',
            'final_rate' => 'integer'
        ];
    }
}
