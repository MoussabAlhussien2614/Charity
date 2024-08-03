<?php

namespace App\Http\Requests\Refer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReferOfferRequest extends FormRequest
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
            'r_first_name' => 'required|string|min:2|max:50',
            'r_last_name' => 'required|string|min:2|max:50',
            'r_phone' => 'required|string|required|regex:/^09\d{8}$/',
            'r_additional_details' => 'nullable|string|max:500',
            'r_email' => 'required|email|max:100',
            'relation_with_beneficiary' => 'required|string|max:50',
            'offer_status' => 'required|in:pending',
            'first_name' => 'required|string|min:2',
            'last_name' => 'required|string|min:2',
            'father_name' => 'required|string|min:2',
            'mother_name' => 'required|string|min:2',
            'living_status' => 'required|string',
            'birth_date' => 'required|date|before:today',
            'mobile_number' => 'required|regex:/^09\d{8}$/',
            'birth_place' => 'required|string',
            'marital_status' => 'required|string',
            'educational_level' => 'required|string',
            'profession' => 'required|string',
            'previous_address' => 'required|string',
            'current_address' => 'required|string',
            'telephone_number' => 'required|string',
            'partner_name' => 'required|string',
            'partner_father_name' => 'required|string',
            'partner_mother_name' => 'required|string',
            'partner_birth_date' => 'required|date',
            'partner_birth_place' => 'required|string',
            'family_members_number' => 'required|integer',
            'males_number' => 'required|integer',
            'female_number' => 'required|integer',
            'family_provider_name' => 'required|string',
            'family_provider_identity' => 'required|string',
            'people_count_on_fp' => 'required|integer',
            'under18' => 'required|integer',
            'above18' => 'required|integer',
            'above60' => 'required|integer',
            'special_needs' => 'required|string',
            'special_needs_situation' => 'required|string',
            'relatives_at_home' => 'required|string',
            'children' => 'required|array',
            'children.*.name' => 'required|string',
            'children.*.c_birth_date' => 'required|date',
            'children.*.c_birth_place' => 'required|string',
            'children.*.educational_status' => 'required|string',
            'income' => 'required|string',
            'income_source' => 'required|string',
            'additional_details' => 'required|string',
            'status' => 'required|string',
            'rent' => 'required|string',
            'rooms_num' => 'required|integer',
            'house_situation' => 'required|string',
            'aid_suggested' => ['required', 'array', 'min:1', 'max:4'], // ALI AND MOUSAAB change the max = 4 if you added a now type of aid !!
            'aid_suggested.*' => ['required', Rule::in(['food', 'clothes', 'money', 'medicine'])],
            'report_author' => 'required|string',
            'team' => 'required|array',
            'visit_starting_date' => 'required|string',
            'visit_ending_date' => 'required|string',
            'visit_period' => 'required|string',
            'day' => 'required|string',
            'date' => 'required|date',
            'final_rate' => 'required|int'
        ];
    }
}
