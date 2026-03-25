<?php

namespace App\Http\Requests\Application;

use Illuminate\Foundation\Http\FormRequest;

class DeclarationsRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'declare_no_corruption' => 'required|accepted',
            'declare_no_conflict'   => 'required|accepted',
            'declare_not_debarred'  => 'required|accepted',
            'declare_info_true'     => 'required|accepted',
            'declare_no_bankruptcy' => 'required|accepted',
            'signatory_name'        => 'required|string|max:255',
            'signatory_position'    => 'required|string|max:255',
            'signature_date'        => 'required|date|before_or_equal:today',
        ];
    }

    public function messages(): array
    {
        return [
            'declare_no_corruption.accepted' => 'You must declare compliance with anti-corruption requirements.',
            'declare_no_conflict.accepted'   => 'You must declare no conflict of interest.',
            'declare_not_debarred.accepted'  => 'You must declare you are not debarred from public procurement.',
            'declare_info_true.accepted'     => 'You must declare that all information provided is true and accurate.',
            'declare_no_bankruptcy.accepted' => 'You must declare your company is not under bankruptcy proceedings.',
        ];
    }
}
