<?php

namespace App\Http\Requests\Auth;

use App\Enums\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:100'],
            'nik'      => ['required', 'regex:/^[0-9]+$/', 'max:30', 'unique:users,nik'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'whatsapp' => ['required', 'string', 'min:10', 'max:20'],
            'role'     => ['required', Rule::enum(Role::class)],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'nik.required'       => 'NIK wajib diisi.',
            'nik.regex'          => 'NIK hanya boleh berupa angka (tanpa awalan huruf).',
            'nik.unique'         => 'NIK ini sudah terdaftar pada akun lain.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email ini sudah terdaftar. Silakan gunakan email lain atau langsung masuk.',
            'whatsapp.required'  => 'Nomor WhatsApp wajib diisi.',
            'whatsapp.min'       => 'Nomor WhatsApp minimal 10 digit.',
            'role.required'      => 'Pilih peran kamu (Teknisi atau Manager).',
            'role.enum'          => 'Peran yang dipilih tidak valid.',
            'password.required'  => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min'       => 'Kata sandi minimal 8 karakter.',
        ];
    }
}
