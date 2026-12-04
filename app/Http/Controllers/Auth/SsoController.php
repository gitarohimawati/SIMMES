<?php

namespace App\Http\Controllers\Auth;

use App\Enums\AccountStatus;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\WhatsAppService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;

class SsoController extends Controller
{
    public function redirectToGoogle(): RedirectResponse
    {
        if (empty(config('services.google.client_id')) || empty(config('services.google.client_secret'))) {
            return back()->withErrors([
                'email' => 'Google SSO belum aktif karena GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET di file .env masih kosong.',
            ]);
        }

        return Socialite::driver('google')
            ->redirectUrl(url('/auth/google/callback'))
            ->redirect();
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')
                ->redirectUrl(url('/auth/google/callback'))
                ->user();
        } catch (\Throwable $e) {
            Log::warning('Google SSO callback gagal.', [
                'exception' => $e::class,
                'message' => $e->getMessage(),
                'host' => $request->getHost(),
                'secure' => $request->isSecure(),
            ]);

            return redirect()->route('login')->withErrors([
                'email' => 'Autentikasi Google SSO gagal atau dibatalkan. Silakan coba lagi.',
            ]);
        }

        $email = strtolower(trim((string) $googleUser->getEmail()));
        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $email)
            ->first();

        if ($user) {
            $statusValue = $user->status instanceof AccountStatus ? $user->status->value : (string) $user->status;
            if ($statusValue !== 'aktif') {
                return redirect()->route('login')->withErrors([
                    'email' => 'Akun Anda belum aktif atau ditolak.',
                ]);
            }

            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar'    => $googleUser->getAvatar(),
            ]);

            Auth::login($user, true);
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        session([
            'sso_google_user' => [
                'google_id' => $googleUser->getId(),
                'name'      => $googleUser->getName(),
                'email'     => $email,
                'avatar'    => $googleUser->getAvatar(),
            ],
        ]);

        return redirect()->route('auth.sso.complete');
    }

    public function showComplete(): View|RedirectResponse
    {
        $ssoUser = session('sso_google_user');
        if (!$ssoUser) {
            return redirect()->route('login');
        }

        return view('auth.sso-complete', [
            'ssoUser' => $ssoUser,
            'roles'   => Role::cases(),
        ]);
    }

    public function storeComplete(Request $request): RedirectResponse
    {
        $ssoUser = session('sso_google_user');
        if (!$ssoUser) {
            return redirect()->route('login');
        }

        $d = $request->validate([
            'nik'      => ['required', 'regex:/^[0-9]+$/', 'max:30', 'unique:users,nik'],
            'role'     => ['required', Rule::enum(Role::class)],
            'whatsapp' => ['required', 'string', 'min:10', 'max:20'],
        ], [
            'nik.required'      => 'NIK wajib diisi.',
            'nik.regex'         => 'NIK hanya boleh berupa angka (tanpa awalan huruf).',
            'nik.unique'        => 'NIK ini sudah terdaftar pada akun lain.',
            'role.required'     => 'Pilih posisi/peran (Teknisi atau Manager).',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
        ]);

        $rawWa = trim($d['whatsapp']);
        $cleanWa = WhatsAppService::normalizeNumber($rawWa) ?? $rawWa;

        $user = User::create([
            'name'      => $ssoUser['name'] ?: $ssoUser['email'],
            'email'     => $ssoUser['email'],
            'google_id' => $ssoUser['google_id'],
            'avatar'    => $ssoUser['avatar'] ?? null,
            'nik'       => trim($d['nik']),
            'role'      => Role::from($d['role']),
            'whatsapp'  => $cleanWa,
            'status'    => AccountStatus::Aktif,
            'password'  => null,
        ]);

        session()->forget('sso_google_user');
        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }
}
