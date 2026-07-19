<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssignmentImportRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Policy 'update' sudah di-handle di controller; di sini kembalikan true.
        return true;
    }

    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'mimes:xlsx', 'max:10240'], // 10MB
            'mode' => ['nullable', 'in:append,update'],
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'Berkas Excel wajib diunggah.',
            'file.mimes'    => 'Format harus .xlsx.',
            'file.max'      => 'Ukuran maksimum berkas adalah 10MB.',
            'mode.in'       => 'Mode import tidak valid.',
        ];
    }
}
