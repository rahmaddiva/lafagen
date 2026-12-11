<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class ResetPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email'],
            // Password baru mengikuti kebijakan kombinasi (Password::defaults):
            // min 8 + huruf besar-kecil + angka; wajib dikonfirmasi.
            'password' => ['required', 'string', Password::defaults(), 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.letters' => 'Password baru harus memuat huruf.',
            'password.mixed' => 'Password baru harus memuat huruf besar dan huruf kecil.',
            'password.numbers' => 'Password baru harus memuat angka.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ];
    }
}
