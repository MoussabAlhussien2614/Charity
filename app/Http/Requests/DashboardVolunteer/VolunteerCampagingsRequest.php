<?php

namespace App\Http\Requests\DashboardVolunteer;

use Illuminate\Foundation\Http\FormRequest;

class VolunteerCampagingsRequest extends FormRequest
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
            'photo'=> 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'name'=> 'required|string',
            'start_date'=> 'required|date',
            'volunteer_needed'=> 'required|Integer',
           // 'volunteer_number'=> 'required|Integer',
            'caption'=> 'required|string',
        ];
    }
}
