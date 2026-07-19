<?php

namespace App\Modules\Assignment\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitAssignmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $assignment = $this->route('assignment');
        
        return $this->user()->can('submit', $assignment);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $assignment = $this->route('assignment');
        
        $rules = [
            'submit' => ['nullable', 'boolean'],
        ];

        // Add validation based on assignment type
        switch ($assignment->type) {
            case 'multiple_choice':
                $rules['answers'] = ['required', 'array'];
                $rules['answers.*'] = ['required', 'string'];
                break;
            case 'essay':
                $rules['content'] = ['required', 'string', 'min:10'];
                break;
            case 'file_upload':
                $rules['file'] = ['required', 'file', 'max:10240']; // 10MB max
                break;
        }

        return $rules;
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'answers' => 'jawaban',
            'content' => 'konten jawaban',
            'file' => 'file',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'answers.required' => 'Jawaban wajib dipilih.',
            'answers.array' => 'Format jawaban tidak valid.',
            'answers.*.required' => 'Semua jawaban wajib diisi.',
            'content.required' => 'Konten jawaban wajib diisi.',
            'content.min' => 'Konten jawaban minimal 10 karakter.',
            'file.required' => 'File wajib diunggah.',
            'file.file' => 'File yang diunggah tidak valid.',
            'file.max' => 'Ukuran file tidak boleh lebih dari 10MB.',
        ];
    }
}

