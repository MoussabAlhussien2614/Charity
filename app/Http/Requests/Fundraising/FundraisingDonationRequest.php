<?php

namespace App\Http\Requests\Fundraising;

use Illuminate\Foundation\Http\FormRequest;

class FundraisingDonationRequest extends FormRequest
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
            'first_name' => 'required|string|min:2',
            'last_name' => 'required|string|min:2',
            'phone_num' => 'required|regex:/^09\d{8}$/',
            'pay_method' => 'required|string|in:electronic_payment,cash_by_anybody',
            'amount' => 'required|numeric|min:5000',
            'Electronic_payment' => 'required_if:pay_method,electronic_payment|string|in:Syriatel_Cash,MTN_Cash|exclude_unless:pay_method,electronic_payment',
            'region_id' => 'required_if:pay_method,cash_by_anybody|integer|exclude_unless:pay_method,cash_by_anybody',
            'street' => 'required_if:pay_method,cash_by_anybody|string|exclude_unless:pay_method,cash_by_anybody',
            'details' => 'required_if:pay_method,cash_by_anybody|string|exclude_unless:pay_method,cash_by_anybody',
        ];
    }
}
