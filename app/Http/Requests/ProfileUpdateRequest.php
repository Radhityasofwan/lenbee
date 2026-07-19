<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        $roleRaw = $this->user()?->role;
        $role = $roleRaw instanceof \BackedEnum ? strtolower((string) $roleRaw->value) : strtolower((string) $roleRaw);
        $requireWa = in_array($role, ['student', 'parent'], true);

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($this->user()->id)],
            'whatsapp' => array_filter([
                $requireWa ? 'required' : 'nullable',
                'string',
                'max:20',
                'regex:/^62[0-9]{8,14}$/',
            ]),
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('whatsapp')) {
            $wa = (string) $this->input('whatsapp', '');
            $wa = preg_replace('/\D+/', '', $wa);
            if (str_starts_with($wa, '0')) {
                $wa = '62' . substr($wa, 1);
            }
            $this->merge(['whatsapp' => $wa]);
        }
    }

    public function messages(): array
    {
        return [
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi untuk siswa/ortu.',
            'whatsapp.regex'    => 'Format WhatsApp gunakan 62xxxxxxxxxx (tanpa spasi).',
        ];
    }
}
