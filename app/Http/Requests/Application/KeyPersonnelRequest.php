<?php

namespace App\Http\Requests\Application;

use Illuminate\Foundation\Http\FormRequest;

class KeyPersonnelRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'personnel'                             => 'required|array|min:1|max:10',
            'personnel.*.name'                      => 'required|string|max:255',
            'personnel.*.role'                      => 'required|string|max:255',
            'personnel.*.qualification'             => 'required|string|max:255',
            'personnel.*.institution'               => 'nullable|string|max:255',
            'personnel.*.years_experience'          => 'required|integer|min:0|max:60',
            'personnel.*.is_full_time'              => 'required|boolean',
            'personnel.*.nationality'               => 'nullable|string|max:100',
            'personnel.*.professional_license'      => 'nullable|string|max:100',
        ];
    }
}
