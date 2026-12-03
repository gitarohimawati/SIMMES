<?php

namespace App\Http\Controllers\Auth;

use App\Enums\AccountStatus;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register', ['roles' => Role::cases()]);
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $roleEnum = Role::from($request->string('role')->toString());
        $nik = trim($request->string('nik')->toString());

        // Format nomor WhatsApp jika memungkinkan
        $rawWa = trim($request->string('whatsapp')->toString());
        $cleanWa = \App\Services\WhatsAppService::normalizeNumber($rawWa) ?? $rawWa;

        $user = User::create([
            'name'     => trim($request->string('name')->toString()),
            'nik'      => $nik,
            'email'    => strtolower(trim($request->string('email')->toString())),
            'whatsapp' => $cleanWa,
            'password' => $request->string('password')->toString(), // di-hash otomatis oleh cast
            'role'     => $roleEnum,
            'status'   => AccountStatus::Aktif,
        ]);

        return redirect()
            ->route('login')
            ->with('status', "Pendaftaran berhasil! Akun {$user->role->label()} dengan NIK {$user->nik} sudah aktif. Silakan masuk menggunakan Email atau NIK Anda.");
    }
}
