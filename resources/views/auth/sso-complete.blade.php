@extends('layouts.auth')

@section('title', 'Lengkapi Akun SSO')
@section('heading', 'Lengkapi Data Akun')

@section('content')
<form method="POST" action="{{ route('auth.sso.complete.store') }}" class="card" novalidate>
  @csrf

  <p class="notice" style="margin-bottom:4px">
    Terhubung dengan Google: <b>{{ $ssoUser['name'] }}</b> ({{ $ssoUser['email'] }}).
    Lengkapi NIK angka dan posisi Anda untuk masuk ke SIMMES.
  </p>

  @if ($errors->any())
    <div class="alert" role="alert">
      @foreach ($errors->all() as $message)
        <p>{{ $message }}</p>
      @endforeach
    </div>
  @endif

  <div class="field">
    <label for="nik">NIK (Hanya Angka)</label>
    <input id="nik" name="nik" type="text" inputmode="numeric" pattern="[0-9]+" value="{{ old('nik') }}" autocomplete="off" autofocus required>
    <small style="color:var(--slate-600);font-size:12px;margin-top:4px;display:block">
      Masukkan angka NIK karyawan tanpa awalan huruf.
    </small>
  </div>

  <div class="field">
    <label for="role">Posisi / Peran</label>
    <select id="role" name="role" required>
      <option value="" disabled @selected(! old('role'))>Pilih peran</option>
      @foreach ($roles as $role)
        <option value="{{ $role->value }}" @selected(old('role') === $role->value)>{{ $role->label() }}</option>
      @endforeach
    </select>
  </div>

  <div class="field">
    <label for="whatsapp">Nomor WhatsApp</label>
    <input id="whatsapp" name="whatsapp" type="tel" value="{{ old('whatsapp') }}" autocomplete="tel" required>
  </div>

  <button type="submit" class="btn">Simpan &amp; Masuk</button>

  <p class="alt"><a href="{{ route('login') }}">Kembali ke Halaman Login</a></p>
</form>
@endsection
