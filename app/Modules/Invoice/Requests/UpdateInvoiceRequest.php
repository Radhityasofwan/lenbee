<?php

namespace App\Modules\Invoice\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $invoice = $this->route('invoice');
        
        return $this->user()->can('update', $invoice);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:users,id'],
            'issue_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:issue_date'],
            'amount' => ['required', 'numeric', 'min:0'],
            'description' => ['required', 'string', 'max:500'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'user_id' => 'pengguna',
            'issue_date' => 'tanggal terbit',
            'due_date' => 'tanggal jatuh tempo',
            'amount' => 'jumlah',
            'description' => 'deskripsi',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'user_id.required' => 'Pengguna wajib dipilih.',
            'user_id.exists' => 'Pengguna yang dipilih tidak valid.',
            'issue_date.required' => 'Tanggal terbit wajib diisi.',
            'issue_date.date' => 'Tanggal terbit harus berupa tanggal yang valid.',
            'due_date.required' => 'Tanggal jatuh tempo wajib diisi.',
            'due_date.date' => 'Tanggal jatuh tempo harus berupa tanggal yang valid.',
            'due_date.after_or_equal' => 'Tanggal jatuh tempo harus setelah atau sama dengan tanggal terbit.',
            'amount.required' => 'Jumlah wajib diisi.',
            'amount.numeric' => 'Jumlah harus berupa angka.',
            'amount.min' => 'Jumlah tidak boleh kurang dari 0.',
            'description.required' => 'Deskripsi wajib diisi.',
            'description.max' => 'Deskripsi tidak boleh lebih dari 500 karakter.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            // Validate that the selected user belongs to the same tenant
            if ($this->user_id) {
                $user = \App\Models\User::find($this->user_id);
                if ($user && $user->tenant_id !== $this->user()->tenant_id) {
                    $validator->errors()->add('user_id', 'Pengguna yang dipilih tidak valid.');
                }
            }

            // Prevent updating paid invoices
            $invoice = $this->route('invoice');
            if ($invoice && $invoice->isPaid()) {
                $validator->errors()->add('amount', 'Invoice yang sudah lunas tidak dapat diubah.');
            }
        });
    }
}

