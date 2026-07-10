<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PasienImportConfirmRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'import_key' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'import_key.required' => 'Kunci import tidak valid.',
        ];
    }
}
