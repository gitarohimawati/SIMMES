@extends('layouts.auth')

@section('title', 'Daftar')
@section('heading', 'Daftar Akun')

@section('content')
<form method="POST" action="{{ route('register.store') }}" class="card" novalidate>
  @csrf

  <p class="notice" style="margin-bottom:2px;font-size:12.5px">
    Pendaftaran akun dikhususkan untuk posisi <b>Teknisi</b> dan <b>Manajemen</b>.
  </p>

  @if ($errors->any())
    <div class="alert" role="alert">
      @foreach ($errors->all() as $message)
        <p>{{ $message }}</p>
      @endforeach
    </div>
  @endif

  <div class="field">
    <label for="name">Nama lengkap</label>
    <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" autofocus required>
  </div>

  <div class="field">
    <label for="nik">NIK (Hanya Angka)</label>
    <input id="nik" name="nik" type="text" inputmode="numeric" pattern="[0-9]+" value="{{ old('nik') }}" autocomplete="off" required>
    <small style="color:var(--slate-600);font-size:12px;margin-top:4px;display:block">
      Isi dengan angka NIK karyawan tanpa awalan huruf.
    </small>
  </div>

  <div class="field">
    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
  </div>

  <div class="field">
    <label for="whatsapp">Nomor WhatsApp</label>
    <input id="whatsapp" name="whatsapp" type="tel" value="{{ old('whatsapp') }}" autocomplete="tel" required>
    <small style="color:var(--slate-600);font-size:12px;margin-top:4px;display:block">
      Nomor ini terhubung untuk notifikasi penugasan perbaikan &amp; jadwal maintenance otomatis.
    </small>
  </div>

  <div class="field">
    <label for="role">Posisi / Peran</label>
    <select id="role" name="role" required>
      <option value="" disabled @selected(! old('role'))>Pilih posisi</option>
      @foreach ($roles as $role)
        <option value="{{ $role->value }}" @selected(old('role') === $role->value)>{{ $role->label() }}</option>
      @endforeach
    </select>
  </div>

  <div class="field">
    <label for="password">Kata sandi</label>
    <input id="password" name="password" type="password" autocomplete="new-password" required>
    <small style="color:var(--slate-600);font-size:12px;margin-top:4px;display:block">
      Minimal 8 karakter.
    </small>
  </div>

  <div class="field">
    <label for="password_confirmation">Konfirmasi kata sandi</label>
    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
  </div>

  <button type="submit" class="btn">Daftar Sekarang</button>

  <div style="display:flex;align-items:center;gap:10px;margin:4px 0;color:var(--slate-400);font-size:12px">
    <span style="flex:1;height:1px;background:var(--slate-200)"></span>
    <span>atau</span>
    <span style="flex:1;height:1px;background:var(--slate-200)"></span>
  </div>

  <a href="{{ route('auth.google') }}"
     style="display:flex;align-items:center;justify-content:center;gap:10px;height:46px;border-radius:10px;border:1.5px solid var(--slate-200);background:#fff;color:var(--slate-800);font-weight:700;font-size:14px;text-decoration:none">
    <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
      <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
      <path fill="#34A853" d="M12 24c3.3 0 6.08-1.09 8.105-2.96l-3.88-3.05c-1.1.74-2.51 1.18-4.225 1.18-3.24 0-5.99-2.19-6.97-5.14H1.04v3.14C3.05 21.17 7.21 24 12 24Z"/>
      <path fill="#FBBC05" d="M5.03 14.03A7.18 7.18 0 0 1 4.65 12c0-.7.13-1.39.38-2.03V6.83H1.04A11.98 11.98 0 0 0 0 12c0 1.94.46 3.77 1.04 5.17l3.99-3.14Z"/>
      <path fill="#EA4335" d="M12 4.77c1.8 0 3.41.62 4.68 1.84l3.51-3.51C18.07 1.19 15.3 0 12 0 7.21 0 3.05 2.83 1.04 6.83l3.99 3.14c.98-2.95 3.73-5.2 6.97-5.2Z"/>
    </svg>
    <span>Daftar / Masuk dengan Google (SSO)</span>
  </a>

  <p class="alt">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
  <p class="alt" style="margin-top:2px"><a href="{{ route('home') }}">&larr; Kembali ke Beranda Pelaporan</a></p>
</form>
@endsection
