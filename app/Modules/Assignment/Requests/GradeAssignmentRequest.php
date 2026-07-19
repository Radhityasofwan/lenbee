<?php

namespace App\Modules\Assignment\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GradeAssignmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $assignment = $this->route('assignment');
        
        return $this->user()->can('grade', $assignment);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'grade' => ['required', 'numeric', 'min:0', 'max:100'],
            'feedback' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'grade' => 'nilai',
            'feedback' => 'feedback',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'grade.required' => 'Nilai wajib diisi.',
            'grade.numeric' => 'Nilai harus berupa angka.',
            'grade.min' => 'Nilai tidak boleh kurang dari 0.',
            'grade.max' => 'Nilai tidak boleh lebih dari 100.',
            'feedback.max' => 'Feedback tidak boleh lebih dari 1000 karakter.',
        ];
    }
}

