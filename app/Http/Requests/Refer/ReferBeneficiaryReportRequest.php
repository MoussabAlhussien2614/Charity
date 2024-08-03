<?php

namespace App\Http\Requests\Refer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReferBeneficiaryReportRequest extends FormRequest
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
            'aid_suggested' => ['required', 'array', 'min:1', 'max:4'], // ALI AND MOUSAAB change the max = 4 if you added a now type of aid !!
            'aid_suggested.*' => ['required', Rule::in(['food', 'clothes', 'money', 'medicine'])],
            'report_author'=> 'required|string',
            'team' => 'required|array',
            'visit_starting_date'=> 'required|string',
            'visit_ending_date'=> 'required|string',
            'visit_period'=> 'required|string',
            'day' => 'required|string',
            'date' => 'required|date',
            'final_rate' => 'required|int'
        ];
    }
}
