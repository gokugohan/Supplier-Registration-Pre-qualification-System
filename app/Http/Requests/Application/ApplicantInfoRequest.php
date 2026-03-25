<?php

namespace App\Http\Requests\Application;

use App\Models\Supplier;
use Illuminate\Foundation\Http\FormRequest;

class ApplicantInfoRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'company_name'          => 'required|string|max:255',
            'trading_name'          => 'nullable|string|max:255',
            'nif_number'            => 'required|string|regex:/^\d{9}$/',
            'sorca_number'          => 'nullable|string|max:50',
            'business_type'         => 'required|in:local,foreign_registered,joint_venture',
            'address_street'        => 'required|string|max:255',
            'address_suco'          => 'nullable|string|max:100',
            'address_district'      => 'required|in:' . implode(',', Supplier::$districts),
            'address_country'       => 'required|string|max:100',
            'phone'                 => 'required|string|max:30',
            'fax'                   => 'nullable|string|max:30',
            'email'                 => 'required|email|max:255',
            'website'               => 'nullable|url|max:255',
            'established_year'      => 'required|integer|min:1975|max:' . date('Y'),
            'number_of_employees'   => 'required|integer|min:1|max:100000',
        ];
    }

    public function messages(): array
    {
        return [
            'nif_number.regex' => 'NIF number must be exactly 9 digits.',
            'address_district.in' => 'Please select a valid Timor-Leste district.',
        ];
    }
}
