<?php

namespace App\Modules\Material\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMaterialRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $program = $this->route('program');
        
        return $this->user()->can('manageContent', $program);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:text,pdf,video,external_link'],
        ];

        // Add content validation based on type
        switch ($this->input('type')) {
            case 'text':
                $rules['content'] = ['required', 'string'];
                break;
            case 'pdf':
                $rules['file'] = ['required', 'file', 'mimes:pdf', 'max:10240']; // 10MB max
                break;
            case 'video':
                $rules['content'] = ['required', 'url'];
                break;
            case 'external_link':
                $rules['content'] = ['required', 'url'];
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
            'title' => 'judul materi',
            'type' => 'tipe materi',
            'content' => 'konten',
            'file' => 'file PDF',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul materi wajib diisi.',
            'title.max' => 'Judul materi tidak boleh lebih dari 255 karakter.',
            'type.required' => 'Tipe materi wajib dipilih.',
            'type.in' => 'Tipe materi tidak valid.',
            'content.required' => 'Konten wajib diisi.',
            'content.url' => 'Konten harus berupa URL yang valid.',
            'file.required' => 'File PDF wajib diunggah.',
            'file.mimes' => 'File harus berformat PDF.',
            'file.max' => 'Ukuran file tidak boleh lebih dari 10MB.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // If type is text and content is empty, set it to null
        if ($this->input('type') === 'text' && empty($this->input('content'))) {
            $this->merge(['content' => null]);
        }
    }
}

