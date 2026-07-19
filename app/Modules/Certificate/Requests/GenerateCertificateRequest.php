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
            'score_source' => ['nullable', 'in:average_all,assignment,assignments'],
            'assignment_id' => ['nullable', 'integer', 'exists:assignments,id'],
            'assignment_ids' => ['nullable', 'array'],
            'assignment_ids.*' => ['integer', 'exists:assignments,id'],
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
            'score_source' => 'sumber nilai',
            'assignment_id' => 'tugas',
            'assignment_ids' => 'tugas',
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
            'score_source.in' => 'Sumber nilai tidak valid.',
            'assignment_id.exists' => 'Tugas yang dipilih tidak valid.',
            'assignment_ids.array' => 'Daftar tugas tidak valid.',
            'assignment_ids.*.exists' => 'Ada tugas yang tidak valid.',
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
                if ($student && !$student->isStudent()) {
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

            // Validate assignment source when required
            $source = $this->score_source ?? 'average_all';

            if ($source === 'assignment') {
                if (!$this->assignment_id) {
                    $validator->errors()->add('assignment_id', 'Tugas wajib dipilih untuk sumber nilai ini.');
                } else {
                    $assignment = \App\Models\Assignment::find($this->assignment_id);
                    if (!$assignment) {
                        $validator->errors()->add('assignment_id', 'Tugas yang dipilih tidak valid.');
                    } else {
                        if ($this->program_id && (int) $assignment->program_id !== (int) $this->program_id) {
                            $validator->errors()->add('assignment_id', 'Tugas tidak berada pada program yang dipilih.');
                        }
                        if ($assignment->tenant_id !== $this->user()->tenant_id) {
                            $validator->errors()->add('assignment_id', 'Tugas yang dipilih tidak valid.');
                        }
                    }
                }
            }

            if ($source === 'assignments') {
                $ids = collect($this->assignment_ids ?? [])
                    ->filter(fn ($v) => $v !== null && $v !== '')
                    ->map(fn ($v) => (int) $v)
                    ->unique()
                    ->values();

                if ($ids->isEmpty()) {
                    $validator->errors()->add('assignment_ids', 'Minimal satu tugas harus dipilih.');
                } else {
                    $assignments = \App\Models\Assignment::whereIn('id', $ids)->get();
                    foreach ($assignments as $assignment) {
                        if ($this->program_id && (int) $assignment->program_id !== (int) $this->program_id) {
                            $validator->errors()->add('assignment_ids', 'Ada tugas yang bukan milik program yang dipilih.');
                            break;
                        }
                        if ($assignment->tenant_id !== $this->user()->tenant_id) {
                            $validator->errors()->add('assignment_ids', 'Ada tugas yang tidak valid.');
                            break;
                        }
                    }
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

            // Validate that the student has scores (or graded submissions) for this program
            if ($this->student_id && $this->program_id) {
                $hasScores = \App\Models\Score::where('student_id', $this->student_id)
                    ->where('program_id', $this->program_id)
                    ->exists();

                $hasGradedSubmissions = \App\Models\AssignmentSubmission::where('student_id', $this->student_id)
                    ->whereNotNull('grade')
                    ->whereHas('assignment', function ($q) {
                        $q->where('program_id', $this->program_id);
                    })
                    ->exists();

                if (!$hasScores && !$hasGradedSubmissions) {
                    $validator->errors()->add('student_id', 'Siswa belum memiliki nilai untuk program ini.');
                }

                if ($source === 'assignment' && $this->assignment_id) {
                    $hasAssignmentGrade = \App\Models\AssignmentSubmission::where('student_id', $this->student_id)
                        ->where('assignment_id', $this->assignment_id)
                        ->whereNotNull('grade')
                        ->exists();

                    $hasAssignmentScore = \App\Models\Score::where('student_id', $this->student_id)
                        ->where('assignment_id', $this->assignment_id)
                        ->exists();

                    if (!$hasAssignmentGrade && !$hasAssignmentScore) {
                        $validator->errors()->add('assignment_id', 'Siswa belum memiliki nilai pada tugas ini.');
                    }
                }

                if ($source === 'assignments') {
                    $ids = collect($this->assignment_ids ?? [])
                        ->filter(fn ($v) => $v !== null && $v !== '')
                        ->map(fn ($v) => (int) $v)
                        ->unique()
                        ->values();

                    if ($ids->isNotEmpty()) {
                        $hasAnyGrade = \App\Models\AssignmentSubmission::where('student_id', $this->student_id)
                            ->whereIn('assignment_id', $ids)
                            ->whereNotNull('grade')
                            ->exists();

                        $hasAnyScore = \App\Models\Score::where('student_id', $this->student_id)
                            ->whereIn('assignment_id', $ids)
                            ->exists();

                        if (!$hasAnyGrade && !$hasAnyScore) {
                            $validator->errors()->add('assignment_ids', 'Siswa belum memiliki nilai pada tugas-tugas yang dipilih.');
                        }
                    }
                }
            }
        });
    }
}

