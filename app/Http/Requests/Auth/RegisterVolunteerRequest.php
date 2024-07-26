<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterVolunteerRequest extends FormRequest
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
            'email' =>'required|string|unique:users,email',
            'password' => 'required|string|confirmed|min:8',
            'first_name' => 'required|string|min:4',
            'last_name'=> 'required|string|min:4',
            'father_name'=> 'required|string|min:4',
            'mother_name'=> 'required|string|min:4',
            'address_id'=> 'required|Integer',
            'phone_num'=> 'required|regex:/^09\d{8}$/',
            'WhatsAPP_num'=> 'required|regex:/^09\d{8}$/',
            'nationality'=> 'required|string',
            'birth_date'=> 'required|date|before:today',
            'has_physical_problems'=> 'required|boolean',
            'volunteering_reasons'=> 'required|string',
            'current_other_charities'=> 'required|string',
            'courses_taken'=> 'required|string',
            'skills'=> 'required|array',
            'potential_gains'=> 'required|string',
            'level_name'=> 'required|string|in:شهادة ابتدائية,شهادة ثانوية,شهادة جامعية,دراسات عليا',
            'school'=> 'required|string',
            'from'=> 'required|date',
            'to'=> 'required|date',
            'certificate'=> 'required|string',
            'specialization'=> 'required_if:level_name,شهادة جامعية|string|nullable',
            'graduation_rate'=> 'required|string',/// should be updated
            'organization'=> 'required|string',
            'period'=> 'required|string',
            'role'=> 'required|string',
            'day_id'=> 'required|Integer',
            'time_id'=> 'required|Integer'
        ];
    }
}
