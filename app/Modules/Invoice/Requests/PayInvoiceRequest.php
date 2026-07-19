<?php

namespace App\Modules\Invoice\Requests;

use App\Models\Transaction;
use Illuminate\Foundation\Http\FormRequest;

class PayInvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $invoice = $this->route('invoice');
        
        return $this->user()->can('pay', $invoice);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $invoice = $this->route('invoice');
        
        return [
            'amount' => [
                'required', 
                'numeric', 
                'min:0.01', 
                'max:' . $invoice->remaining_amount
            ],
            'payment_method' => [
                'required', 
                'in:' . implode(',', array_keys(Transaction::PAYMENT_METHODS))
            ],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'amount' => 'jumlah pembayaran',
            'payment_method' => 'metode pembayaran',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'amount.required' => 'Jumlah pembayaran wajib diisi.',
            'amount.numeric' => 'Jumlah pembayaran harus berupa angka.',
            'amount.min' => 'Jumlah pembayaran minimal Rp 0,01.',
            'amount.max' => 'Jumlah pembayaran tidak boleh melebihi sisa tagihan.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $invoice = $this->route('invoice');
            
            // Check if invoice is still pending
            if ($invoice && !$invoice->isPending()) {
                $validator->errors()->add('amount', 'Invoice ini tidak dapat dibayar.');
            }

            // Check if invoice is not overdue (optional business rule)
            // if ($invoice && $invoice->isOverdue()) {
            //     $validator->errors()->add('amount', 'Invoice ini sudah melewati batas waktu pembayaran.');
            // }
        });
    }
}

