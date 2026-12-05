@extends('layouts.auth')

@section('title', 'Masuk')
@section('heading', 'Masuk')

@section('content')
<form method="POST" action="{{ route('login.store') }}" class="card" novalidate>
  @csrf

  <p class="notice" style="margin-bottom:2px;font-size:12.5px">
    Akses login dikhususkan bagi <b>Teknisi</b> dan <b>Manajemen</b>.
    Untuk melaporkan kerusakan mesin tanpa login, silakan gunakan halaman <a href="{{ route('home') }}#lapor-langsung" style="color:var(--red-700);font-weight:700">Beranda Publik</a>.
  </p>

  @if (session('status'))
    <p class="notice">{{ session('status') }}</p>
  @endif

  @if ($errors->any())
    <div class="alert" role="alert">
      @foreach ($errors->all() as $message)
        <p>{{ $message }}</p>
      @endforeach
    </div>
  @endif

  <div class="field">
    <label for="email">Email atau NIK</label>
    <input id="email" name="email" type="text" value="{{ old('email') }}" autocomplete="username" autofocus required>
  </div>

  <div class="field">
    <label for="password">Kata sandi</label>
    <input id="password" name="password" type="password" autocomplete="current-password" required>
  </div>

  <button type="submit" class="btn">Masuk</button>

  <div style="display:flex;align-items:center;gap:10px;margin:4px 0;color:var(--slate-400);font-size:12px">
    <span style="flex:1;height:1px;background:var(--slate-200)"></span>
    <span>atau</span>
    <span style="flex:1;height:1px;background:var(--slate-200)"></span>
  </div>

  <a href="{{ route('auth.google') }}"
     style="display:flex;align-items:center;justify-content:center;gap:10px;height:46px;border-radius:10px;border:1.5px solid var(--slate-200);background:#fff;color:var(--slate-800);font-weight:700;font-size:14px;text-decoration:none;transition:all .15s ease">
    <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
      <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
      <path fill="#34A853" d="M12 24c3.3 0 6.08-1.09 8.105-2.96l-3.88-3.05c-1.1.74-2.51 1.18-4.225 1.18-3.24 0-5.99-2.19-6.97-5.14H1.04v3.14C3.05 21.17 7.21 24 12 24Z"/>
      <path fill="#FBBC05" d="M5.03 14.03A7.18 7.18 0 0 1 4.65 12c0-.7.13-1.39.38-2.03V6.83H1.04A11.98 11.98 0 0 0 0 12c0 1.94.46 3.77 1.04 5.17l3.99-3.14Z"/>
      <path fill="#EA4335" d="M12 4.77c1.8 0 3.41.62 4.68 1.84l3.51-3.51C18.07 1.19 15.3 0 12 0 7.21 0 3.05 2.83 1.04 6.83l3.99 3.14c.98-2.95 3.73-5.2 6.97-5.2Z"/>
    </svg>
    <span>Masuk dengan Google</span>
  </a>

  <p class="alt" style="margin-top:8px">Lupa sandi atau NIK? Masuk dengan akun Google yang emailnya terdaftar di SIMMES. SSO akan mengenali akun Anda tanpa meminta sandi atau NIK.</p>

  <p class="alt">Belum punya akun Teknisi / Manajemen? <a href="{{ route('register') }}">Daftar</a></p>
  <p class="alt" style="margin-top:2px"><a href="{{ route('home') }}">&larr; Kembali ke Beranda Pelaporan</a></p>
</form>
@endsection
