<?php

namespace App\Modules\Program\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProgramRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $program = $this->route('program');
        
        return $this->user()->can('update', $program);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'cover_art' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'difficulty' => ['required', 'in:beginner,intermediate,advanced'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul program',
            'description' => 'deskripsi',
            'cover_art' => 'gambar sampul',
            'difficulty' => 'tingkat kesulitan',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul program wajib diisi.',
            'title.max' => 'Judul program tidak boleh lebih dari 255 karakter.',
            'description.required' => 'Deskripsi wajib diisi.',
            'cover_art.image' => 'File harus berupa gambar.',
            'cover_art.mimes' => 'Gambar harus berformat jpeg, png, jpg, atau gif.',
            'cover_art.max' => 'Ukuran gambar tidak boleh lebih dari 2MB.',
            'difficulty.required' => 'Tingkat kesulitan wajib dipilih.',
            'difficulty.in' => 'Tingkat kesulitan tidak valid.',
        ];
    }
}

