<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdatePasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            // Wajib password saat ini: mencegah pengambilalihan sesi.
            'current_password' => ['required', 'string', 'current_password'],
            // Password baru mengikuti kebijakan kombinasi (Password::defaults):
            // min 8 + huruf besar-kecil + angka; harus dikonfirmasi & beda dari lama.
            'password' => ['required', 'string', Password::defaults(), 'confirmed', 'different:current_password'],
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.current_password' => 'Password saat ini tidak cocok.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.letters' => 'Password baru harus memuat huruf.',
            'password.mixed' => 'Password baru harus memuat huruf besar dan huruf kecil.',
            'password.numbers' => 'Password baru harus memuat angka.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.different' => 'Password baru tidak boleh sama dengan password saat ini.',
        ];
    }
}
