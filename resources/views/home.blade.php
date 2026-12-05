<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
  <meta name="theme-color" content="#c8102e">
  <title>SIMMES · Monitoring &amp; Pelaporan Kerusakan Mesin</title>
  <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v=2">
  <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
  <link rel="apple-touch-icon" href="{{ asset('images/favicon.png') }}?v=2">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/simmes.css') }}?v={{ filemtime(public_path('css/simmes.css')) }}">
  <style>
    :root {
      --hc-red: #c8102e;
      --hc-red-dark: #9e0b22;
      --hc-red-soft: #fff1f2;
      --hc-ink: #111827;
      --hc-muted: #64748b;
    }

    * { box-sizing: border-box; }
    body.hc-body {
      margin: 0;
      background: #ffffff;
      color: var(--hc-ink);
      font-family: 'Inter', system-ui, -apple-system, sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      position: relative;
      overflow-x: hidden;
    }

    /* TOP NAVBAR MINIMAL & LEBIH LEBAR DI DESKTOP */
    .hc-nav {
      position: sticky;
      top: 0;
      z-index: 50;
      background: rgba(255, 255, 255, 0.96);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid #f1f5f9;
    }
    .hc-nav-inner {
      max-width: 1380px;
      width: 100%;
      margin: 0 auto;
      padding: 16px 40px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
    }
    .hc-brand {
      display: inline-flex;
      align-items: center;
      gap: 11px;
      text-decoration: none;
      color: var(--hc-ink);
      font-weight: 800;
      font-size: 20px;
      letter-spacing: -0.3px;
    }
    .hc-brand-logo {
      width: 36px;
      height: 36px;
      border-radius: 10px;
      background: linear-gradient(135deg, #0f172a 0%, #334155 100%);
      color: #fff;
      display: grid;
      place-items: center;
      font-weight: 800;
      font-size: 16px;
    }
    .hc-brand-accent { color: var(--hc-red); }

    .hc-menu {
      display: flex;
      align-items: center;
      gap: 28px;
    }
    .hc-menu a,
    .hc-menu button {
      background: none;
      border: 0;
      border-bottom: 2px solid transparent;
      text-decoration: none;
      color: #475569;
      font-family: inherit;
      font-size: 14px;
      font-weight: 600;
      padding: 6px 2px;
      cursor: pointer;
      transition: color .15s, border-color .15s;
    }
    .hc-menu a:hover,
    .hc-menu a.active,
    .hc-menu button:hover {
      color: var(--hc-ink);
      border-bottom-color: var(--hc-red);
    }

    /* MAIN 2-COLUMN SPLIT LAYOUT (AGAK TENGAH & PROPORSIONAL) */
    .hc-shell {
      max-width: 1380px;
      width: 100%;
      flex: 1;
      margin: 0 auto;
      padding: 28px 40px 72px;
      display: grid;
      grid-template-columns: 1.15fr 0.85fr;
      gap: 64px;
      align-items: center;
      align-content: center;
      position: relative;
      z-index: 2;
    }

    /* KOLOM KIRI */
    .hc-live-pill {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 7px 16px;
      border-radius: 999px;
      border: 1px solid #e2e8f0;
      background: #fff;
      font-size: 13px;
      font-weight: 600;
      color: #334155;
      box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
      margin-bottom: 24px;
    }
    .hc-live-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: #16a34a;
      box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.16);
      animation: hc-live-pulse 1.8s ease-out infinite;
    }
    @keyframes hc-live-pulse {
      0%, 100% { box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.16); }
      50% { box-shadow: 0 0 0 6px rgba(22, 163, 74, 0.06); }
    }
    @media (prefers-reduced-motion: reduce) {
      .hc-live-dot { animation: none; }
    }
    .hc-title {
      margin: 0 0 18px;
      font-family: 'Poppins', 'Inter', sans-serif;
      font-size: clamp(34px, 4.1vw, 54px);
      line-height: 1.12;
      font-weight: 800;
      color: #18181b;
      letter-spacing: -1px;
    }
    .hc-title .accent { color: var(--hc-red); }
    .hc-title-mobile-break { display: none; }
    .hc-desc {
      margin: 0 0 28px;
      font-size: 16px;
      line-height: 1.7;
      color: #475569;
      max-width: 600px;
    }

    /* BUTTON LAPOR LANGSUNG DI BAWAH QUOTES JUDUL */
    .hc-cta-row {
      display: flex;
      align-items: center;
      gap: 14px;
      flex-wrap: wrap;
    }
    .hc-btn-cta {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 15px 30px;
      border: 0;
      border-radius: 999px;
      background: var(--hc-red);
      color: #fff;
      font-family: inherit;
      font-weight: 800;
      font-size: 15px;
      cursor: pointer;
      text-decoration: none;
      box-shadow: 0 14px 28px -8px rgba(200, 16, 46, 0.52);
      transition: transform .15s, background .15s;
    }
    .hc-btn-cta:hover {
      background: var(--hc-red-dark);
      color: #fff;
      transform: translateY(-2px);
    }
    .hc-cta-note {
      font-size: 13px;
      color: #64748b;
      font-weight: 500;
    }

    /* KOLOM KANAN: KARTU LOGIN PAGE BERSIH & LEGA */
    .hc-login-card {
      background: rgba(255, 255, 255, 0.94);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid #e2e8f0;
      border-radius: 24px;
      box-shadow: 0 24px 54px -22px rgba(15, 23, 42, 0.16);
      padding: 34px 36px 28px;
      max-width: 500px;
      width: 100%;
      margin-left: auto;
    }
    .hc-login-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 6px;
    }
    .hc-login-head h2 {
      margin: 0;
      font-size: 22px;
      font-weight: 800;
      color: var(--hc-ink);
    }
    .hc-login-sub {
      margin: 0 0 20px;
      font-size: 13.5px;
      color: var(--hc-muted);
      line-height: 1.55;
    }
    .hc-field {
      margin-bottom: 16px;
    }
    .hc-field label {
      display: block;
      font-size: 13px;
      font-weight: 700;
      color: #334155;
      margin-bottom: 6px;
    }
    .hc-input {
      width: 100%;
      height: 46px;
      padding: 0 14px;
      border-radius: 12px;
      border: 1.5px solid #e2e8f0;
      background: #f8fafc;
      font: inherit;
      font-size: 14px;
      color: var(--hc-ink);
      outline: none;
      transition: border-color .15s, background .15s, box-shadow .15s;
    }
    .hc-input:focus {
      background: #fff;
      border-color: var(--hc-red);
      box-shadow: 0 0 0 4px rgba(200, 16, 46, 0.12);
    }
    .hc-pw-wrap {
      position: relative;
      display: flex;
      align-items: center;
    }
    .hc-pw-wrap .hc-input { padding-right: 44px; }
    .hc-pw-toggle {
      position: absolute;
      right: 10px;
      border: 0;
      background: transparent;
      color: #64748b;
      cursor: pointer;
      display: grid;
      place-items: center;
      padding: 4px;
    }
    .hc-pw-toggle svg { width: 18px; height: 18px; }
    .hc-login-btn {
      width: 100%;
      height: 48px;
      border: 0;
      border-radius: 12px;
      background: var(--hc-red);
      color: #fff;
      font-weight: 800;
      font-size: 15px;
      cursor: pointer;
      box-shadow: 0 10px 22px -8px rgba(200, 16, 46, 0.5);
      transition: background .15s;
    }
    .hc-login-btn:hover { background: var(--hc-red-dark); }
    .hc-sso-btn {
      width: 100%;
      height: 46px;
      border-radius: 12px;
      border: 1.5px solid #e2e8f0;
      background: #fff;
      color: #1e293b;
      font-weight: 700;
      font-size: 13.5px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      text-decoration: none;
      transition: border-color .15s, background .15s;
    }
    .hc-sso-btn:hover { border-color: #cbd5e1; background: #f8fafc; }
    .hc-login-foot {
      margin: 16px 0 0;
      text-align: center;
      font-size: 13px;
      color: var(--hc-muted);
    }
    .hc-login-foot a {
      color: var(--hc-red);
      font-weight: 700;
      text-decoration: none;
    }
    .hc-login-foot a:hover { text-decoration: underline; }

    .hc-desc-mobile,
    .hc-mobile-guide {
      display: none;
    }

    /* RESPONSIF TABLET & MOBILE */
    @media (max-width: 1024px) {
      .hc-nav-inner { padding: 14px 24px; }
      .hc-shell {
        grid-template-columns: 1fr;
        gap: 32px;
        padding: 36px 24px 150px;
        align-items: start;
        align-content: center;
      }
      .hc-login-card { margin-left: 0; max-width: 100%; }
    }
    @media (max-width: 768px) {
      .hc-login-col { display: none; }
      .hc-desc-desktop { display: none; }
      .hc-desc-mobile { display: block; }
      .hc-title-mobile-break { display: inline; }
      .hc-mobile-guide {
        display: block;
        margin-top: 18px;
        padding: 14px 12px;
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 10px 26px -14px rgba(15, 23, 42, 0.12);
      }
      .hc-mobile-guide-title {
        font-size: 12px;
        font-weight: 700;
        color: #18181b;
        text-align: center;
        margin: 0 0 12px;
      }
      .hc-flow-grid {
        display: grid;
        grid-template-columns: 1fr auto 1fr auto 1fr;
        align-items: start;
        gap: 4px;
      }
      .hc-flow-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 6px;
      }
      .hc-flow-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: grid;
        place-items: center;
      }
      .hc-flow-icon svg {
        width: 24px;
        height: 24px;
      }
      .hc-flow-title {
        font-size: 11.5px;
        font-weight: 700;
        color: #18181b;
        line-height: 1.2;
      }
      .hc-flow-note {
        font-size: 10.5px;
        color: #64748b;
        line-height: 1.3;
      }
      .hc-flow-arrow {
        padding-top: 15px;
        color: #cbd5e1;
        display: flex;
        align-items: center;
        justify-content: center;
      }
      .hc-flow-arrow svg {
        width: 16px;
        height: 16px;
      }
    }
    @media (max-width: 640px) {
      body.hc-body { height: 100dvh; min-height: 0; overflow: hidden; }
      .hc-nav-inner { padding: 10px 14px; }
      .hc-brand { font-size: 16px; gap: 8px; }
      .hc-brand-logo { width: 28px; height: 28px; font-size: 13px; border-radius: 8px; }
      .hc-menu { gap: 16px; }
      .hc-menu a, .hc-menu button { font-size: 13px; }
      .hc-shell { flex: 1 1 auto; min-height: 0; padding: 48px 16px 40px; gap: 20px; align-content: start; }
      .hc-live-pill { margin-bottom: 12px; padding: 4px 10px; font-size: 11px; max-width: calc(100% - 92px); }
      .hc-title { font-size: 39px; line-height: 1.1; letter-spacing: -0.5px; margin-bottom: 10px; }
      .hc-desc { font-size: 15px; line-height: 1.5; margin-bottom: 16px; }
      .hc-cta-row { align-items: flex-start; }
      .hc-btn-cta { width: 70%; justify-content: flex-start; padding: 11px 12px; gap: 6px; font-size: 12px; font-weight: 700; }
      .hc-cta-note { font-size: 11.5px; width: auto; text-align: left; }
      .hc-login-card { padding: 18px 16px; border-radius: 16px; }
      .hc-login-head h2 { font-size: 17px; }
      .hc-login-sub { font-size: 12px; margin-bottom: 14px; }
      .hc-field { margin-bottom: 12px; }
      .hc-field label { font-size: 12px; margin-bottom: 4px; }
      .hc-input { height: 38px; padding: 0 11px; font-size: 13px; border-radius: 9px; }
      .hc-login-btn { height: 40px; font-size: 13px; border-radius: 10px; }
      .hc-sso-btn { height: 38px; font-size: 12.5px; border-radius: 10px; }
      .hc-login-foot { font-size: 12px; margin-top: 12px; }
      #publicReportModal .grid.g2 { grid-template-columns: 1fr; }
      #publicReportModal h3 { font-size: 15px !important; }
      #publicReportModal label.f, #publicReportModal .input, #publicReportModal .textarea { font-size: 13px; }
    }
  </style>
</head>
<body class="hc-body">

  @include('partials.animated-bg')

  @php
    $isTechnicianUser = auth()->check() && auth()->user()->isTeknisi();
    $hasReportErrors = $errors->hasAny([
      'reporter_name', 'reporter_department', 'reporter_contact',
      'reporter_notes', 'machine_name', 'complaint', 'urgency', 'files.*'
    ]);
  @endphp

  {{-- TOP NAVBAR BERSIH (TANPA BUTTON LOGIN/DAFTAR & LINK MINIMAL) --}}
  <header class="hc-nav">
    <div class="hc-nav-inner">
      <a href="{{ route('home') }}" class="hc-brand">
        <span class="hc-brand-logo">S</span>
        <span>SIM<span class="hc-brand-accent">MES</span></span>
      </a>

      <nav class="hc-menu" aria-label="Navigasi Beranda">
        <a href="{{ route('home') }}" class="active">Beranda</a>
        @auth
          <a href="{{ route('dashboard') }}">Dashboard</a>
        @else
          <a href="{{ route('login') }}" title="Masuk dengan Email, NIK, atau Google">Login</a>
        @endauth
      </nav>
    </div>
  </header>

  <main class="hc-shell">

    {{-- KOLOM KIRI: JUDUL + QUOTES + BUTTON LAPOR LANGSUNG --}}
    <section>
      <div class="hc-live-pill">
        <span class="hc-live-dot"></span>
        <span>{{ $activeMachines }} mesin aktif · {{ $openTicketsCount }} perbaikan berjalan</span>
      </div>

      <h1 class="hc-title">
        Pantau mesin<span class="hc-title-mobile-break"><br></span> pabrik, <span class="accent">lapor</span><span class="hc-title-mobile-break"><br></span> <span class="accent">lebih cepat.</span>
      </h1>

      <p class="hc-desc hc-desc-desktop">
        Portal login dikhususkan bagi <b>Teknisi</b> dan <b>Manajemen</b>. Karyawan atau operator non-teknisi yang melihat kerusakan mesin secara langsung dapat segera melapor melalui tombol di bawah tanpa perlu login.
      </p>

      <p class="hc-desc hc-desc-mobile">
        Melihat mesin bermasalah atau rusak? Laporkan langsung tanpa perlu login agar teknisi segera menanganinya.
      </p>

      {{-- BUTTON LAPOR LANGSUNG (HANYA UNTUK KARYAWAN BIASA / SELAIN TEKNISI) --}}
      @if ($isTechnicianUser)
        <div class="hc-cta-row">
          <a href="{{ route('teknisi.laporan.create') }}" class="hc-btn-cta">
            <span>🛠️ Buat Laporan via Portal Teknisi</span>
            <span>&rarr;</span>
          </a>
          <span class="hc-cta-note">Form lapor publik dikhususkan untuk karyawan selain teknisi.</span>
        </div>
      @else
        <div class="hc-cta-row">
          <button type="button" class="hc-btn-cta" onclick="openPublicReportModal()">
            <span>🚨 Lapor Kerusakan Langsung</span>
            <span>&rarr;</span>
          </button>
          <span class="hc-cta-note">Gratis akses · Tanpa perlu login</span>
        </div>

        {{-- ALUR GAMBAR RINGKAS KHUSUS MOBILE --}}
        <div class="hc-mobile-guide" aria-label="Alur pelaporan cepat">
          <p class="hc-mobile-guide-title">Alur Lapor Cepat</p>
          <div class="hc-flow-grid">
            <div class="hc-flow-item">
              <div class="hc-flow-icon" style="background:#fff1f2;color:#c8102e;border:1px solid #fecdd3">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M9 11V6a2 2 0 0 1 4 0v5"/>
                  <path d="M13 10.5a2 2 0 0 1 4 0V14a6 6 0 0 1-6 6h-1.5a5 5 0 0 1-4.3-2.4L3.5 14a1.8 1.8 0 0 1 2.7-2.3L9 14"/>
                </svg>
              </div>
              <div class="hc-flow-title">1. Klik Lapor</div>
              <div class="hc-flow-note">Tanpa login</div>
            </div>

            <div class="hc-flow-arrow" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>
              </svg>
            </div>

            <div class="hc-flow-item">
              <div class="hc-flow-icon" style="background:#eff6ff;color:#2563eb;border:1px solid #bfdbfe">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="5" y="3" width="14" height="18" rx="2.5"/>
                  <path d="M9 8h6"/><path d="M9 12h6"/><path d="M9 16h4"/>
                </svg>
              </div>
              <div class="hc-flow-title">2. Isi Data</div>
              <div class="hc-flow-note">Mesin &amp; keluhan</div>
            </div>

            <div class="hc-flow-arrow" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>
              </svg>
            </div>

            <div class="hc-flow-item">
              <div class="hc-flow-icon" style="background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76Z"/>
                </svg>
              </div>
              <div class="hc-flow-title">3. Ditangani</div>
              <div class="hc-flow-note">Masuk ke teknisi</div>
            </div>
          </div>
        </div>
      @endif
    </section>

    {{-- KOLOM KANAN: LOGIN PAGE UNTUK TEKNISI & MANAJEMEN (TAMPIL DI DESKTOP, DI MOBILE PINDAH KE LINK NAVBAR) --}}
    <section class="hc-login-col">
      <div class="hc-login-card">
        @auth
          <div class="hc-login-head">
            <h2>Sudah Masuk</h2>
            <span class="chip" style="background:#f0fdf4;color:#15803d;font-size:11px;font-weight:700">Aktif</span>
          </div>
          <p class="hc-login-sub">
            Anda saat ini login sebagai <b>{{ auth()->user()->name }}</b> (NIK: {{ auth()->user()->nik ?? '-' }}).
          </p>
          <div style="display:grid;gap:10px">
            <a href="{{ route('dashboard') }}" class="hc-login-btn" style="display:flex;align-items:center;justify-content:center;text-decoration:none">
              Buka Dashboard &rarr;
            </a>
            <form method="POST" action="{{ route('logout') }}" style="margin:0">
              @csrf
              <button type="submit" class="hc-sso-btn" style="cursor:pointer">Keluar Akun</button>
            </form>
          </div>
        @else
          <div class="hc-login-head">
            <h2>Masuk Portal</h2>
            <span class="chip" style="background:#fff1f2;color:#c8102e;font-size:11px;font-weight:700">Teknisi &amp; Manajemen</span>
          </div>
          <p class="hc-login-sub">
            Masuk menggunakan Email atau NIK angka karyawan untuk mengelola tugas perbaikan &amp; pemeliharaan mesin.
          </p>

          @if (session('status'))
            <div class="flash" style="margin-bottom:14px;font-size:13px">{{ session('status') }}</div>
          @endif

          @if ($errors->any() && !$hasReportErrors)
            <div class="flash bad" style="margin-bottom:14px;font-size:13px">
              <div style="flex:1">
                @foreach ($errors->all() as $message)
                  <div>{{ $message }}</div>
                @endforeach
              </div>
            </div>
          @endif

          <form method="POST" action="{{ route('login.store') }}" novalidate>
            @csrf

            <div class="hc-field">
              <label for="home_email">Email atau NIK</label>
              <input id="home_email" class="hc-input" name="email" type="text" value="{{ old('email') }}" autocomplete="username" required>
            </div>

            <div class="hc-field">
              <label for="home_password">Kata sandi</label>
              <div class="hc-pw-wrap">
                <input id="home_password" class="hc-input" name="password" type="password" autocomplete="current-password" required>
                <button type="button" id="homePwToggle" class="hc-pw-toggle" aria-label="Tampilkan kata sandi">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/>
                  </svg>
                </button>
              </div>
            </div>

            <button type="submit" class="hc-login-btn">Masuk</button>

            <div style="display:flex;align-items:center;gap:10px;margin:14px 0;color:#94a3b8;font-size:12px">
              <span style="flex:1;height:1px;background:#e2e8f0"></span>
              <span>atau</span>
              <span style="flex:1;height:1px;background:#e2e8f0"></span>
            </div>

            <a href="{{ route('auth.google') }}" class="hc-sso-btn">
              <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                <path fill="#34A853" d="M12 24c3.3 0 6.08-1.09 8.105-2.96l-3.88-3.05c-1.1.74-2.51 1.18-4.225 1.18-3.24 0-5.99-2.19-6.97-5.14H1.04v3.14C3.05 21.17 7.21 24 12 24Z"/>
                <path fill="#FBBC05" d="M5.03 14.03A7.18 7.18 0 0 1 4.65 12c0-.7.13-1.39.38-2.03V6.83H1.04A11.98 11.98 0 0 0 0 12c0 1.94.46 3.77 1.04 5.17l3.99-3.14Z"/>
                <path fill="#EA4335" d="M12 4.77c1.8 0 3.41.62 4.68 1.84l3.51-3.51C18.07 1.19 15.3 0 12 0 7.21 0 3.05 2.83 1.04 6.83l3.99 3.14c.98-2.95 3.73-5.2 6.97-5.2Z"/>
              </svg>
              <span>Masuk dengan Google</span>
            </a>

            <p class="hc-login-foot" style="margin-top:8px">Lupa sandi atau NIK? Gunakan akun Google dengan email yang terdaftar di SIMMES untuk masuk tanpa mengisi keduanya.</p>

            <p class="hc-login-foot">
              Belum punya akun Teknisi / Manajemen? <a href="{{ route('register') }}">Daftar</a>
            </p>
          </form>
        @endauth
      </div>
    </section>

  </main>

  {{-- MODAL POPUP TIMBUL: LAPOR KERUSAKAN LANGSUNG (KHUSUS KARYAWAN SELAIN TEKNISI) --}}
  @unless ($isTechnicianUser)
    <div id="publicReportModal" class="quick-modal-backdrop" style="display:none;z-index:99999" onclick="if(event.target===this) closePublicReportModal()">
      <form method="POST" action="{{ route('public.lapor.store') }}" enctype="multipart/form-data" class="quick-modal-card" style="width:min(660px, 100%)" onclick="event.stopPropagation()" autocomplete="off">
        @csrf

        {{-- Header Modal --}}
        <div style="padding:18px 24px 14px;background:#fff6f7;border-bottom:1px solid var(--rose200);display:flex;align-items:flex-start;justify-content:space-between;gap:12px">
          <div>
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px">
              <span class="chip-dot" style="width:9px;height:9px;background:var(--r700)"></span>
              <h3 style="margin:0;font-size:17.5px;font-weight:800;color:var(--r800)">🚨 Lapor Kerusakan Mesin Langsung</h3>
            </div>
            <span class="tiny muted">Khusus karyawan biasa / non-teknisi yang melihat kerusakan langsung di lapangan. Laporan tampil di portal Teknisi &amp; Manajemen beserta keterangannya.</span>
          </div>
          <button type="button" onclick="closePublicReportModal()" aria-label="Tutup modal laporan" style="width:34px;height:34px;border-radius:10px;border:1px solid var(--line);background:#fff;color:var(--ink2);cursor:pointer;font-size:16px;display:grid;place-items:center;line-height:1;flex-shrink:0">✕</button>
        </div>

        {{-- Body Modal --}}
        <div style="padding:20px 24px;display:grid;gap:14px">
          @if ($errors->any() && $hasReportErrors)
            <div class="flash bad" style="margin:0;font-size:13px">
              <div style="flex:1">
                <b>Periksa kembali isian laporan:</b>
                <ul style="margin:4px 0 0;padding-left:18px;font-weight:500">
                  @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                  @endforeach
                </ul>
              </div>
            </div>
          @endif

          <div style="background:#f8fafc;border:1px solid var(--line);border-radius:14px;padding:16px">
            <b style="font-size:13.5px;color:var(--r800);display:block;margin-bottom:12px">1. Identitas &amp; Keterangan Pelapor</b>
            <div class="grid g2" style="gap:12px;align-items:end">
              <div>
                <label class="f" for="pub_reporter_name" style="margin-top:0">Nama Pelapor <span style="color:var(--r600)">*</span></label>
                <input class="input" id="pub_reporter_name" name="reporter_name" value="{{ old('reporter_name') }}" required>
                @error('reporter_name') <div class="err">{{ $message }}</div> @enderror
              </div>
              <div>
                <label class="f" for="pub_reporter_dept" style="margin-top:0">Bagian / Divisi / Line <span style="color:var(--r600)">*</span></label>
                <input class="input" id="pub_reporter_dept" name="reporter_department" value="{{ old('reporter_department') }}" required>
                @error('reporter_department') <div class="err">{{ $message }}</div> @enderror
              </div>
            </div>

            <div class="grid g2" style="gap:12px;margin-top:12px;align-items:end">
              <div>
                <label class="f" for="pub_reporter_contact" style="margin-top:0">No. HP / WhatsApp <span class="tiny muted">(opsional)</span></label>
                <input class="input" id="pub_reporter_contact" type="tel" name="reporter_contact" value="{{ old('reporter_contact') }}">
              </div>
              <div>
                <label class="f" for="pub_reporter_notes" style="margin-top:0">Keterangan Tambahan <span class="tiny muted">(opsional)</span></label>
                <input class="input" id="pub_reporter_notes" name="reporter_notes" value="{{ old('reporter_notes') }}">
              </div>
            </div>
          </div>

          <div style="background:#ffffff;border:1px solid var(--line);border-radius:14px;padding:16px">
            <b style="font-size:13.5px;color:var(--r800);display:block;margin-bottom:12px">2. Mesin &amp; Keluhan Kerusakan</b>
            @include('partials.machine-picker')

            <label class="f" for="pub_complaint" style="margin-top:14px">Keluhan / Gejala Kerusakan <span style="color:var(--r600)">*</span></label>
            <textarea class="textarea" id="pub_complaint" name="complaint" rows="3" required>{{ old('complaint') }}</textarea>
            @error('complaint') <div class="err">{{ $message }}</div> @enderror

            <label class="f">Tingkat Urgensi <span style="color:var(--r600)">*</span></label>
            <div class="urg">
              @foreach (['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi'] as $v => $l)
                <label><input type="radio" name="urgency" value="{{ $v }}" @checked(old('urgency', 'sedang') === $v)><span>{{ $l }}</span></label>
              @endforeach
            </div>

            <label class="f" style="margin-top:14px">Foto atau Video Kerusakan <span class="tiny muted">(opsional)</span></label>
            <label class="dash" for="pub-modal-file-input" style="min-height:82px;cursor:pointer">
              <span id="pub-modal-file-label">📷 Pilih foto / video kendala</span>
              <input id="pub-modal-file-input" type="file" name="files[]" accept="image/*,video/*" multiple hidden>
            </label>
            <div id="pub-modal-preview-grid" style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:10px"></div>
          </div>
        </div>

        {{-- Footer Modal --}}
        <div class="form-actions-end" style="padding:16px 24px 20px;border-top:1px solid var(--line);display:flex;justify-content:flex-end;gap:10px">
          <button type="button" class="btn" onclick="closePublicReportModal()">Batal</button>
          <button class="btn primary btn-compact" type="submit" style="font-weight:800">Kirim Laporan Kerusakan</button>
        </div>
      </form>
    </div>
  @endunless

  <script>
    function openPublicReportModal() {
      const m = document.getElementById('publicReportModal');
      if (m) {
        if (m.parentElement !== document.body) {
          document.body.appendChild(m);
        }
        m.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        setTimeout(() => {
          const inp = document.getElementById('pub_reporter_name');
          if (inp) inp.focus();
        }, 120);
      }
    }

    function closePublicReportModal() {
      const m = document.getElementById('publicReportModal');
      if (m) {
        m.style.display = 'none';
        document.body.style.overflow = '';
      }
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closePublicReportModal();
    });

    (function () {
      const toggleBtn = document.getElementById('homePwToggle');
      const pwInput = document.getElementById('home_password');
      if (toggleBtn && pwInput) {
        const eye = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>';
        const eyeOff = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.9 17.9A10.9 10.9 0 0112 19C5 19 1 12 1 12a18.7 18.7 0 015.1-5.9M9.9 5.1A10.4 10.4 0 0112 5c7 0 11 7 11 7a18.8 18.8 0 01-2.2 3.2M1 1l22 22"/></svg>';
        toggleBtn.addEventListener('click', function () {
          const show = pwInput.type === 'password';
          pwInput.type = show ? 'text' : 'password';
          toggleBtn.innerHTML = show ? eyeOff : eye;
          toggleBtn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
      }

      const fileInput = document.getElementById('pub-modal-file-input');
      const fileLabel = document.getElementById('pub-modal-file-label');
      const previewGrid = document.getElementById('pub-modal-preview-grid');
      if (fileInput) {
        fileInput.addEventListener('change', function () {
          previewGrid.innerHTML = '';
          const files = Array.from(this.files || []);
          if (files.length === 0) {
            fileLabel.textContent = '📷 Pilih foto / video kendala';
            return;
          }
          fileLabel.textContent = '✔ ' + files.length + ' file dipilih (klik untuk ganti)';
          files.forEach((file) => {
            const box = document.createElement('div');
            box.style.cssText = 'border-radius:12px;overflow:hidden;border:1.5px solid var(--line);aspect-ratio:1;background:#faf6f6';
            const url = URL.createObjectURL(file);
            if (file.type.startsWith('video/')) {
              const v = document.createElement('video');
              v.src = url;
              v.style.cssText = 'width:100%;height:100%;object-fit:cover';
              box.appendChild(v);
            } else {
              const img = document.createElement('img');
              img.src = url;
              img.style.cssText = 'width:100%;height:100%;object-fit:cover';
              box.appendChild(img);
            }
            previewGrid.appendChild(box);
          });
        });
      }
    })();

    @if ($hasReportErrors && !$isTechnicianUser)
      document.addEventListener('DOMContentLoaded', openPublicReportModal);
    @endif
  </script>
</body>
</html>
