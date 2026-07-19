<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FileUploadRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        // Get max file size from config or environment (in MB)
        $maxFileSize = config('lms.max_file_upload_size', 1024); // Default 1GB for Hostinger
        $allowedTypes = config('lms.allowed_file_types', 'pdf,doc,docx,jpg,jpeg,png,mp4,mp3');

        return [
            'file' => [
                'required',
                'file',
                "max:{$maxFileSize}000", // Convert MB to KB for Laravel validation
                "mimes:{$allowedTypes}",
            ],
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        $maxFileSize = config('lms.max_file_upload_size', 1024);
        $allowedTypes = config('lms.allowed_file_types', 'pdf,doc,docx,jpg,jpeg,png,mp4,mp3');

        return [
            'file.required' => 'File harus dipilih.',
            'file.file' => 'File yang dipilih tidak valid.',
            'file.max' => "Ukuran file tidak boleh lebih dari {$maxFileSize}MB.",
            'file.mimes' => "Tipe file harus berupa: {$allowedTypes}.",
            'title.required' => 'Judul file harus diisi.',
            'title.max' => 'Judul file tidak boleh lebih dari 255 karakter.',
            'description.max' => 'Deskripsi tidak boleh lebih dari 1000 karakter.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->hasFile('file')) {
                $file = $this->file('file');
                
                // Additional security checks
                $this->validateFileContent($file, $validator);
                $this->validateFileSize($file, $validator);
            }
        });
    }

    /**
     * Validate file content for security.
     */
    private function validateFileContent($file, $validator)
    {
        // Check for potentially dangerous file extensions
        $dangerousExtensions = ['exe', 'bat', 'cmd', 'com', 'pif', 'scr', 'vbs', 'js', 'jar', 'php', 'asp', 'aspx'];
        $extension = strtolower($file->getClientOriginalExtension());
        
        if (in_array($extension, $dangerousExtensions)) {
            $validator->errors()->add('file', 'Tipe file tidak diizinkan karena alasan keamanan.');
        }

        // Check MIME type matches extension
        $mimeType = $file->getMimeType();
        $expectedMimes = $this->getExpectedMimeTypes($extension);
        
        if (!empty($expectedMimes) && !in_array($mimeType, $expectedMimes)) {
            $validator->errors()->add('file', 'Tipe file tidak sesuai dengan ekstensi file.');
        }
    }

    /**
     * Validate file size against Hostinger limits.
     */
    private function validateFileSize($file, $validator)
    {
        $maxSizeBytes = config('lms.max_file_upload_size', 1024) * 1024 * 1024; // Convert MB to bytes
        
        if ($file->getSize() > $maxSizeBytes) {
            $maxSizeMB = config('lms.max_file_upload_size', 1024);
            $validator->errors()->add('file', "Ukuran file tidak boleh lebih dari {$maxSizeMB}MB.");
        }
    }

    /**
     * Get expected MIME types for file extension.
     */
    private function getExpectedMimeTypes($extension): array
    {
        $mimeMap = [
            'pdf' => ['application/pdf'],
            'doc' => ['application/msword'],
            'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
            'jpg' => ['image/jpeg'],
            'jpeg' => ['image/jpeg'],
            'png' => ['image/png'],
            'mp4' => ['video/mp4'],
            'mp3' => ['audio/mpeg', 'audio/mp3'],
        ];

        return $mimeMap[$extension] ?? [];
    }
}

