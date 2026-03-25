<?php

namespace App\Http\Requests\Application;

use Illuminate\Foundation\Http\FormRequest;

class FinancialCapacityRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'annual_turnover_y1'    => 'required|numeric|min:0',
            'annual_turnover_y2'    => 'required|numeric|min:0',
            'annual_turnover_y3'    => 'required|numeric|min:0',
            'net_worth'             => 'required|numeric',
            'has_credit_line'       => 'required|boolean',
            'credit_line_amount'    => 'nullable|numeric|min:0',
            'bank_name'             => 'required|string|max:255',
            'bank_account_number'   => 'required|string|max:100',
            'bank_branch'           => 'nullable|string|max:255',
            'financial_notes'       => 'nullable|string|max:1000',
        ];
    }
}
