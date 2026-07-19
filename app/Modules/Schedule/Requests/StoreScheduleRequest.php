<?php

namespace App\Modules\Schedule\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreScheduleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->isOwner() || $this->user()->isTeacher();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'program_id' => ['nullable', 'exists:programs,id'],
            'student_id' => ['nullable', 'exists:users,id'],
            'start_time' => ['required', 'date', 'after:now'],
            'end_time' => ['required', 'date', 'after:start_time'],
            'type' => ['required', 'in:online,offline'],
            'location' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul jadwal',
            'description' => 'deskripsi',
            'program_id' => 'program',
            'student_id' => 'siswa',
            'start_time' => 'waktu mulai',
            'end_time' => 'waktu selesai',
            'type' => 'tipe jadwal',
            'location' => 'lokasi',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul jadwal wajib diisi.',
            'title.max' => 'Judul jadwal tidak boleh lebih dari 255 karakter.',
            'program_id.exists' => 'Program yang dipilih tidak valid.',
            'student_id.exists' => 'Siswa yang dipilih tidak valid.',
            'start_time.required' => 'Waktu mulai wajib diisi.',
            'start_time.date' => 'Waktu mulai harus berupa tanggal yang valid.',
            'start_time.after' => 'Waktu mulai harus setelah waktu sekarang.',
            'end_time.required' => 'Waktu selesai wajib diisi.',
            'end_time.date' => 'Waktu selesai harus berupa tanggal yang valid.',
            'end_time.after' => 'Waktu selesai harus setelah waktu mulai.',
            'type.required' => 'Tipe jadwal wajib dipilih.',
            'type.in' => 'Tipe jadwal tidak valid.',
            'location.max' => 'Lokasi tidak boleh lebih dari 255 karakter.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            // Validate that online sessions have a location (URL)
            if ($this->type === 'online' && empty($this->location)) {
                $validator->errors()->add('location', 'Lokasi (URL) wajib diisi untuk sesi online.');
            }

            // Validate that the selected student belongs to the same tenant
            if ($this->student_id) {
                $student = \App\Models\User::find($this->student_id);
                if ($student && $student->tenant_id !== $this->user()->tenant_id) {
                    $validator->errors()->add('student_id', 'Siswa yang dipilih tidak valid.');
                }
            }

            // Validate that the selected program belongs to the same tenant
            if ($this->program_id) {
                $program = \App\Models\Program::find($this->program_id);
                if ($program && $program->tenant_id !== $this->user()->tenant_id) {
                    $validator->errors()->add('program_id', 'Program yang dipilih tidak valid.');
                }
            }
        });
    }
}

