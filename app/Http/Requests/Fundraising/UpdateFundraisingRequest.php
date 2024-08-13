<?php

namespace App\Http\Requests\Fundraising;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFundraisingRequest extends FormRequest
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
            'name'=> 'string',
            'photo'=> 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'caption'=> 'string',
            'start_date'=> 'date',
            'end_date'=> 'date',
            'goal'=> 'numeric',
        ];
    }
}
