<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PasienImportUploadRequest extends FormRequest
{
    public function authorize(): bool
    {
        // role check handled by middleware in routes
        return true;
    }

    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'mimes:xlsx', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'File Excel wajib diunggah.',
            'file.mimes' => 'Format file harus .xlsx.',
        ];
    }
}

