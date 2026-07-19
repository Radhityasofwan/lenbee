<?php

namespace App\Modules\Assignment\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAssignmentRequest extends FormRequest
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
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'type' => ['required', 'in:multiple_choice,essay,file_upload'],
            'material_id' => ['nullable', 'exists:materials,id'],
            'due_date' => ['nullable', 'date', 'after:now'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul tugas',
            'description' => 'deskripsi',
            'type' => 'tipe tugas',
            'material_id' => 'materi terkait',
            'due_date' => 'batas waktu',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul tugas wajib diisi.',
            'title.max' => 'Judul tugas tidak boleh lebih dari 255 karakter.',
            'description.required' => 'Deskripsi wajib diisi.',
            'type.required' => 'Tipe tugas wajib dipilih.',
            'type.in' => 'Tipe tugas tidak valid.',
            'material_id.exists' => 'Materi yang dipilih tidak valid.',
            'due_date.date' => 'Batas waktu harus berupa tanggal yang valid.',
            'due_date.after' => 'Batas waktu harus setelah waktu sekarang.',
        ];
    }
}

