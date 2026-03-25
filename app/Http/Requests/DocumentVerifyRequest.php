<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DocumentVerifyRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'action'            => 'required|in:verify,reject',
            'rejection_reason'  => 'required_if:action,reject|nullable|string|max:500',
        ];
    }
}
