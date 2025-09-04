<?php

namespace App\Modules\Certificate\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GenerateCertificateRequest extends FormRequest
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
            'student_id' => ['required', 'exists:users,id'],
            'program_id' => ['required', 'exists:programs,id'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'student_id' => 'siswa',
            'program_id' => 'program',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'student_id.required' => 'Siswa wajib dipilih.',
            'student_id.exists' => 'Siswa yang dipilih tidak valid.',
            'program_id.required' => 'Program wajib dipilih.',
            'program_id.exists' => 'Program yang dipilih tidak valid.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            // Validate that the selected student belongs to the same tenant
            if ($this->student_id) {
                $student = \App\Models\User::find($this->student_id);
                if ($student && $student->tenant_id !== $this->user()->tenant_id) {
                    $validator->errors()->add('student_id', 'Siswa yang dipilih tidak valid.');
                }
                
                // Validate that the student has the correct role
                if ($student && $student->role !== 'student') {
                    $validator->errors()->add('student_id', 'Pengguna yang dipilih bukan siswa.');
                }
            }

            // Validate that the selected program belongs to the same tenant
            if ($this->program_id) {
                $program = \App\Models\Program::find($this->program_id);
                if ($program && $program->tenant_id !== $this->user()->tenant_id) {
                    $validator->errors()->add('program_id', 'Program yang dipilih tidak valid.');
                }
            }

            // Check if certificate already exists for this student and program
            if ($this->student_id && $this->program_id) {
                $existingCertificate = \App\Models\Certificate::where('student_id', $this->student_id)
                    ->where('program_id', $this->program_id)
                    ->first();

                if ($existingCertificate) {
                    $validator->errors()->add('student_id', 'Sertifikat untuk siswa dan program ini sudah ada.');
                }
            }

            // Validate that the student has scores for this program
            if ($this->student_id && $this->program_id) {
                $hasScores = \App\Models\Score::where('student_id', $this->student_id)
                    ->where('program_id', $this->program_id)
                    ->exists();

                if (!$hasScores) {
                    $validator->errors()->add('student_id', 'Siswa belum memiliki nilai untuk program ini.');
                }
            }
        });
    }
}

