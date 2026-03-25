<?php

namespace App\Http\Requests\Application;

use Illuminate\Foundation\Http\FormRequest;

class TechnicalCapacityRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'has_quality_system'        => 'required|boolean',
            'quality_certification'     => 'nullable|string|max:100',
            'certification_expiry'      => 'nullable|date|after:today',
            'major_equipment'           => 'nullable|array',
            'major_equipment.*.name'    => 'required|string|max:255',
            'major_equipment.*.quantity'=> 'required|integer|min:1',
            'major_equipment.*.ownership'=> 'required|in:owned,leased,rented',
            'workshop_area_m2'          => 'nullable|numeric|min:0',
            'has_laboratory'            => 'required|boolean',
            'technical_notes'           => 'nullable|string|max:1000',
        ];
    }
}
