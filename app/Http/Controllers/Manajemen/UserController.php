<?php

namespace App\Http\Controllers\Manajemen;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('manajemen.pengguna.index', [
            'pending' => User::where('status', 'pending')->latest()->get(),
            'active'  => User::where('status', 'aktif')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('manajemen.pengguna.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'role'          => ['required', Rule::in(['teknisi', 'manajemen'])],
            'nik'           => ['required', 'regex:/^[0-9]+$/', 'max:30', 'unique:users,nik'],
            'password'      => ['required', 'string', 'min:4'],
            'email'         => ['required', 'email', 'max:255', 'unique:users,email'],
            'department'    => ['required', 'string', 'max:100'],
            'bagian'        => ['nullable', 'string', 'max:100'],
            'job_title'     => ['nullable', 'string', 'max:100'],
            'work_location' => ['nullable', 'string', 'max:100'],
            'whatsapp'      => ['nullable', 'string', 'max:20'],
        ], [
            'nik.regex' => 'NIK hanya boleh berupa angka tanpa awalan huruf.',
        ]);

        $data['password']    = Hash::make($data['password']);
        $data['status']      = 'aktif';
        $data['approved_at'] = now();
        $data['approved_by'] = auth()->id();

        User::create($data);

        return $this->redirectBack($request, $data['role'], 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('manajemen.pengguna.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $nikRules = ['required', 'max:30', Rule::unique('users', 'nik')->ignore($user->id)];
        if ($request->input('nik') !== $user->nik) {
            $nikRules[] = 'regex:/^[0-9]+$/';
        }

        $data = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'role'          => ['required', Rule::in(['teknisi', 'manajemen'])],
            'nik'           => $nikRules,
            'password'      => ['nullable', 'string', 'min:4'],
            'email'         => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'department'    => ['required', 'string', 'max:100'],
            'bagian'        => ['nullable', 'string', 'max:100'],
            'job_title'     => ['nullable', 'string', 'max:100'],
            'work_location' => ['nullable', 'string', 'max:100'],
            'whatsapp'      => ['nullable', 'string', 'max:20'],
        ], [
            'nik.regex' => 'NIK hanya boleh berupa angka tanpa awalan huruf.',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return $this->redirectBack($request, $data['role'], 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        abort_if($user->is(auth()->user()), 422, 'Akun yang sedang digunakan tidak dapat dihapus.');
        $name = $user->name;
        $user->delete();

        return back()->with('ok', "Pengguna {$name} berhasil dihapus.");
    }

    public function approve(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(['teknisi', 'manajemen'])],
        ]);

        $user->update([
            'role'        => $data['role'],
            'status'      => 'aktif',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        return back()->with('ok', "{$user->name} disetujui sebagai {$data['role']}.");
    }

    public function reject(User $user)
    {
        $user->update(['status' => 'ditolak']);

        return back()->with('ok', "Pendaftaran pengguna {$user->name} telah ditolak.");
    }

    private function redirectBack(Request $request, string $role, string $message)
    {
        $route = ($request->input('from') === 'teknisi' || $role === 'teknisi')
            ? route('manajemen.teknisi.index')
            : route('manajemen.pengguna.index');

        return redirect($route)->with('ok', $message)->with('success', $message);
    }
}
