<?php

namespace App\Http\Requests\Application;

use Illuminate\Foundation\Http\FormRequest;

class PastExperienceRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'contracts'                         => 'required|array|min:1|max:10',
            'contracts.*.client_name'           => 'required|string|max:255',
            'contracts.*.client_country'        => 'required|string|max:100',
            'contracts.*.contract_value'        => 'required|numeric|min:0',
            'contracts.*.contract_description'  => 'required|string|max:1000',
            'contracts.*.your_role'             => 'required|string|max:255',
            'contracts.*.start_date'            => 'required|date|before:today',
            'contracts.*.completion_date'       => 'required|date|before_or_equal:today|after:contracts.*.start_date',
            'contracts.*.client_contact_name'   => 'required|string|max:255',
            'contracts.*.client_contact_phone'  => 'required|string|max:30',
            'contracts.*.client_contact_email'  => 'nullable|email|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'contracts.required' => 'At least one past contract is required.',
            'contracts.min' => 'Please provide at least one past contract.',
            'contracts.*.contract_value.min' => 'Contract value must be a positive number.',
        ];
    }
}
