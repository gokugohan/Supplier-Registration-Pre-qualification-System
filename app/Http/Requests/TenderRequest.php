<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TenderRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'                         => 'required|string|max:500',
            'description'                   => 'required|string|min:50',
            'category'                      => 'required|in:works,goods,services,consultancy',
            'procuring_entity'              => 'required|string|max:255',
            'budget_estimate'               => 'nullable|numeric|min:0',
            'prequalification_deadline'     => 'required|date|after:today',
            'tender_deadline'               => 'nullable|date|after:prequalification_deadline',
        ];
    }
}
