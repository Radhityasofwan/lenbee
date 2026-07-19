<?php

namespace App\Modules\Assignment\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAssignmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $assignment = $this->route('assignment');
        
        return $this->user()->can('update', $assignment);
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
            'due_date' => ['nullable', 'date'],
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
        ];
    }
}

