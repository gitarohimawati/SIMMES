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

    /* ANIMASI BACKGROUND PERBAIKAN & MONITORING MESIN */
    .hc-bg-stage {
      position: fixed;
      inset: 0;
      pointer-events: none;
      z-index: 0;
      overflow: hidden;
    }
    .hc-gear-cluster {
      position: absolute;
      left: -60px;
      bottom: -55px;
      width: clamp(300px, 34vw, 480px);
      height: clamp(300px, 34vw, 480px);
      opacity: 0.9;
    }
    .hc-repair-cluster-tr {
      position: absolute;
      right: -30px;
      top: 68px;
      width: clamp(220px, 24vw, 340px);
      height: clamp(220px, 24vw, 340px);
      opacity: 0.85;
    }
    .hc-pulse-wave {
      position: absolute;
      left: 0;
      right: 0;
      bottom: 22px;
      width: 100%;
      height: 110px;
      opacity: 0.45;
    }

    .gear-spin-cw {
      transform-box: fill-box;
      transform-origin: center;
      animation: spinCw 28s linear infinite;
    }
    .gear-spin-ccw {
      transform-box: fill-box;
      transform-origin: center;
      animation: spinCcw 18s linear infinite;
    }
    .gear-spin-fast {
      transform-box: fill-box;
      transform-origin: center;
      animation: spinCw 12s linear infinite;
    }
    .wrench-work {
      transform-box: fill-box;
      transform-origin: center;
      animation: wrenchTilt 4.2s ease-in-out infinite;
    }
    .screwdriver-work {
      transform-box: fill-box;
      transform-origin: center;
      animation: screwdriverBob 4.2s ease-in-out infinite;
    }
    .float-slow {
      animation: floatGentle 6s ease-in-out infinite;
    }
    .pulse-line-anim {
      stroke-dasharray: 24 14;
      animation: pulseDash 5s linear infinite;
    }

    @keyframes spinCw {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }
    @keyframes spinCcw {
      from { transform: rotate(0deg); }
      to { transform: rotate(-360deg); }
    }
    @keyframes wrenchTilt {
      0%, 100% { transform: rotate(-6deg); }
      50% { transform: rotate(8deg); }
    }
    @keyframes screwdriverBob {
      0%, 100% { transform: translate(0px, 0px) rotate(4deg); }
      50% { transform: translate(-3px, -3px) rotate(-5deg); }
    }
    @keyframes floatGentle {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
    }
    @keyframes pulseDash {
      from { stroke-dashoffset: 152; }
      to { stroke-dashoffset: 0; }
    }
    @media (prefers-reduced-motion: reduce) {
      .gear-spin-cw, .gear-spin-ccw, .gear-spin-fast, .wrench-work, .screwdriver-work, .float-slow, .pulse-line-anim {
        animation: none !important;
      }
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

    /* MAIN 2-COLUMN SPLIT LAYOUT (LEBIH LEBAR & PROPORSIONAL DI DESKTOP) */
    .hc-shell {
      max-width: 1380px;
      width: 100%;
      margin: 0 auto;
      padding: 48px 40px 64px;
      display: grid;
      grid-template-columns: 1.15fr 0.85fr;
      gap: 64px;
      align-items: center;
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

    /* RESPONSIF TABLET & MOBILE */
    @media (max-width: 1024px) {
      .hc-bg-stage { position: absolute; }
      .hc-gear-cluster {
        width: 240px;
        height: 240px;
        left: -35px;
        bottom: -25px;
        opacity: 0.65;
      }
      .hc-repair-cluster-tr {
        width: 180px;
        height: 180px;
        right: -28px;
        top: 60px;
        opacity: 0.42;
      }
      .hc-pulse-wave {
        height: 80px;
        bottom: 14px;
        opacity: 0.42;
      }
      .hc-nav-inner { padding: 14px 24px; }
      .hc-shell {
        grid-template-columns: 1fr;
        gap: 32px;
        padding: 32px 24px 160px;
        align-items: start;
      }
      .hc-login-card { margin-left: 0; max-width: 100%; }
    }
    @media (max-width: 640px) {
      .hc-nav-inner { padding: 10px 14px; }
      .hc-brand { font-size: 16px; gap: 8px; }
      .hc-brand-logo { width: 28px; height: 28px; font-size: 13px; border-radius: 8px; }
      .hc-menu { gap: 14px; }
      .hc-menu a, .hc-menu button { font-size: 12.5px; }
      .hc-shell { padding: 20px 14px 140px; gap: 20px; }
      .hc-live-pill { margin-bottom: 12px; padding: 4px 10px; font-size: 11px; max-width: calc(100% - 92px); }
      .hc-title { font-size: 23px; line-height: 1.2; letter-spacing: -0.4px; margin-bottom: 10px; }
      .hc-desc { font-size: 13px; line-height: 1.55; margin-bottom: 16px; }
      .hc-btn-cta { width: 100%; justify-content: center; padding: 10px 16px; font-size: 13px; font-weight: 700; }
      .hc-cta-note { font-size: 11.5px; }
      .hc-repair-cluster-tr {
        width: 132px;
        height: 132px;
        right: -24px;
        top: 56px;
        opacity: 0.45;
      }
      .hc-gear-cluster {
        width: 195px;
        height: 195px;
        left: -26px;
        bottom: -18px;
        opacity: 0.65;
      }
      .hc-pulse-wave {
        height: 64px;
        bottom: 12px;
        opacity: 0.42;
      }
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

  {{-- LATAR BELAKANG PUTIH DENGAN ANIMASI RODA GIGI & PERBAIKAN MESIN BERWARNA --}}
  <div class="hc-bg-stage" aria-hidden="true">
    {{-- Gelombang Pulsa Monitoring Mesin di Bagian Bawah --}}
    <svg class="hc-pulse-wave" viewBox="0 0 1440 120" preserveAspectRatio="none">
      <path d="M0,78 L210,78 L245,42 L275,98 L305,22 L335,88 L365,78 L680,78 L715,50 L740,94 L768,30 L795,86 L822,78 L1120,78 L1150,48 L1178,92 L1205,26 L1235,88 L1265,78 L1440,78"
            fill="none" stroke="#fda4af" stroke-width="2.5" opacity="0.55" />
      <path class="pulse-line-anim"
            d="M0,78 L210,78 L245,42 L275,98 L305,22 L335,88 L365,78 L680,78 L715,50 L740,94 L768,30 L795,86 L822,78 L1120,78 L1150,48 L1178,92 L1205,26 L1235,88 L1265,78 L1440,78"
            fill="none" stroke="#c8102e" stroke-width="2.5" opacity="0.72" />
    </svg>

    {{-- Ilustrasi Animasi Roda Gigi Merah Berlubang Putih, Kunci Pas & Obeng (Kiri Bawah) --}}
    <svg class="hc-gear-cluster" viewBox="0 0 420 420">
      <defs>
        <g id="simmes-cog-left">
          <circle cx="0" cy="0" r="51" fill="#ffffff" fill-opacity="1" />
          <path fill-rule="evenodd" d="M 73.31 -15.85 L 96.3 -15.25 Q 98.77 -15.64 99.3 -11.84 A 100.0 100.0 0 0 1 99.3 11.84 Q 98.77 15.64 96.3 15.25 L 73.31 15.85 C 66.91 18.81 60.61 34.01 63.04 40.63 L 78.88 57.31 Q 80.9 58.78 78.59 61.84 A 100.0 100.0 0 0 1 61.84 78.59 Q 58.78 80.9 57.31 78.88 L 40.63 63.04 C 34.01 60.61 18.81 66.91 15.85 73.31 L 15.25 96.3 Q 15.64 98.77 11.84 99.3 A 100.0 100.0 0 0 1 -11.84 99.3 Q -15.64 98.77 -15.25 96.3 L -15.85 73.31 C -18.81 66.91 -34.01 60.61 -40.63 63.04 L -57.31 78.88 Q -58.78 80.9 -61.84 78.59 A 100.0 100.0 0 0 1 -78.59 61.84 Q -80.9 58.78 -78.88 57.31 L -63.04 40.63 C -60.61 34.01 -66.91 18.81 -73.31 15.85 L -96.3 15.25 Q -98.77 15.64 -99.3 11.84 A 100.0 100.0 0 0 1 -99.3 -11.84 Q -98.77 -15.64 -96.3 -15.25 L -73.31 -15.85 C -66.91 -18.81 -60.61 -34.01 -63.04 -40.63 L -78.88 -57.31 Q -80.9 -58.78 -78.59 -61.84 A 100.0 100.0 0 0 1 -61.84 -78.59 Q -58.78 -80.9 -57.31 -78.88 L -40.63 -63.04 C -34.01 -60.61 -18.81 -66.91 -15.85 -73.31 L -15.25 -96.3 Q -15.64 -98.77 -11.84 -99.3 A 100.0 100.0 0 0 1 11.84 -99.3 Q 15.64 -98.77 15.25 -96.3 L 15.85 -73.31 C 18.81 -66.91 34.01 -60.61 40.63 -63.04 L 57.31 -78.88 Q 58.78 -80.9 61.84 -78.59 A 100.0 100.0 0 0 1 78.59 -61.84 Q 80.9 -58.78 78.88 -57.31 L 63.04 -40.63 C 60.61 -34.01 66.91 -18.81 73.31 -15.85 Z M 51.0 0 A 51.0 51.0 0 1 0 -51.0 0 A 51.0 51.0 0 1 0 51.0 0 Z" />
        </g>
      </defs>

      {{-- Gear Besar Merah SIMMES --}}
      <g transform="translate(215, 195)">
        <g class="gear-spin-cw">
          <use href="#simmes-cog-left" transform="scale(0.86)" fill="#c8102e" fill-opacity="0.38" />
        </g>
      </g>

      {{-- Gear Sedang Merah Cerah (Kiri Atas) --}}
      <g transform="translate(88, 170) rotate(22.5)">
        <g class="gear-spin-ccw">
          <use href="#simmes-cog-left" transform="scale(0.56)" fill="#e11d48" fill-opacity="0.44" />
        </g>
      </g>

      {{-- Gear Merah Tua (Bawah Tengah) --}}
      <g transform="translate(155, 315) rotate(12)">
        <g class="gear-spin-ccw">
          <use href="#simmes-cog-left" transform="scale(0.68)" fill="#c8102e" fill-opacity="0.46" />
        </g>
      </g>

      {{-- Gear Merah Rose Kecil (Kanan Bawah) --}}
      <g transform="translate(262, 342) rotate(22.5)">
        <g class="gear-spin-fast">
          <use href="#simmes-cog-left" transform="scale(0.42)" fill="#f43f5e" fill-opacity="0.45" />
        </g>
      </g>

      {{-- Ilustrasi Kunci Pas & Obeng Menyilang (Kiri Bawah) --}}
      <g transform="translate(275, 240) scale(1.08)">
        {{-- Obeng Gagang Merah-Oranye & Batang Baja --}}
        <g transform="rotate(-45 45 45)">
          <g class="screwdriver-work">
            <rect x="8" y="34" width="38" height="22" rx="9" fill="#c8102e" opacity="0.45" stroke="#9e0b22" stroke-width="2" />
            <line x1="16" y1="39" x2="38" y2="39" stroke="#fbbf24" stroke-width="2.2" stroke-linecap="round" opacity="0.7" />
            <line x1="16" y1="51" x2="38" y2="51" stroke="#fff" stroke-width="2" stroke-linecap="round" opacity="0.6" />
            <rect x="46" y="39" width="7" height="12" rx="2" fill="#f59e0b" opacity="0.55" />
            <rect x="53" y="42.5" width="40" height="5" fill="#475569" opacity="0.5" />
            <polygon points="93,42.5 103,40.5 103,49.5 93,47.5" fill="#1e293b" opacity="0.55" />
          </g>
        </g>

        {{-- Kunci Pas Baja Biru-Slate Menyilang --}}
        <g transform="rotate(45 45 45)">
          <g class="wrench-work">
            <path d="M22,38 L78,38 C83,31 94,30 101,36 L90,42 L90,48 L101,54 C94,60 83,59 78,52 L22,52 C17,59 6,60 -1,54 L10,48 L10,42 L-1,36 C6,30 17,31 22,38 Z"
                  fill="#64748b" opacity="0.38" stroke="#334155" stroke-width="2" stroke-linejoin="round" />
            <line x1="28" y1="45" x2="72" y2="45" stroke="#fff" stroke-width="2.5" stroke-linecap="round" opacity="0.7" />
          </g>
        </g>
      </g>
    </svg>

    {{-- Ilustrasi Animasi Roda Gigi Merah Berlubang Putih, Kunci Pas & Obeng (Kanan Atas) --}}
    <svg class="hc-repair-cluster-tr float-slow" viewBox="0 0 320 320">
      <defs>
        <g id="simmes-cog-right">
          <circle cx="0" cy="0" r="51" fill="#ffffff" fill-opacity="1" />
          <path fill-rule="evenodd" d="M 73.31 -15.85 L 96.3 -15.25 Q 98.77 -15.64 99.3 -11.84 A 100.0 100.0 0 0 1 99.3 11.84 Q 98.77 15.64 96.3 15.25 L 73.31 15.85 C 66.91 18.81 60.61 34.01 63.04 40.63 L 78.88 57.31 Q 80.9 58.78 78.59 61.84 A 100.0 100.0 0 0 1 61.84 78.59 Q 58.78 80.9 57.31 78.88 L 40.63 63.04 C 34.01 60.61 18.81 66.91 15.85 73.31 L 15.25 96.3 Q 15.64 98.77 11.84 99.3 A 100.0 100.0 0 0 1 -11.84 99.3 Q -15.64 98.77 -15.25 96.3 L -15.85 73.31 C -18.81 66.91 -34.01 60.61 -40.63 63.04 L -57.31 78.88 Q -58.78 80.9 -61.84 78.59 A 100.0 100.0 0 0 1 -78.59 61.84 Q -80.9 58.78 -78.88 57.31 L -63.04 40.63 C -60.61 34.01 -66.91 18.81 -73.31 15.85 L -96.3 15.25 Q -98.77 15.64 -99.3 11.84 A 100.0 100.0 0 0 1 -99.3 -11.84 Q -98.77 -15.64 -96.3 -15.25 L -73.31 -15.85 C -66.91 -18.81 -60.61 -34.01 -63.04 -40.63 L -78.88 -57.31 Q -80.9 -58.78 -78.59 -61.84 A 100.0 100.0 0 0 1 -61.84 -78.59 Q -58.78 -80.9 -57.31 -78.88 L -40.63 -63.04 C -34.01 -60.61 -18.81 -66.91 -15.85 -73.31 L -15.25 -96.3 Q -15.64 -98.77 -11.84 -99.3 A 100.0 100.0 0 0 1 11.84 -99.3 Q 15.64 -98.77 15.25 -96.3 L 15.85 -73.31 C 18.81 -66.91 34.01 -60.61 40.63 -63.04 L 57.31 -78.88 Q 58.78 -80.9 61.84 -78.59 A 100.0 100.0 0 0 1 78.59 -61.84 Q 80.9 -58.78 78.88 -57.31 L 63.04 -40.63 C 60.61 -34.01 66.91 -18.81 73.31 -15.85 Z M 51.0 0 A 51.0 51.0 0 1 0 -51.0 0 A 51.0 51.0 0 1 0 51.0 0 Z" />
        </g>
      </defs>

      {{-- Gear Besar Merah SIMMES (Kanan Atas) --}}
      <g transform="translate(212, 112)">
        <g class="gear-spin-ccw">
          <use href="#simmes-cog-right" transform="scale(0.72)" fill="#c8102e" fill-opacity="0.38" />
        </g>
      </g>

      {{-- Gear Sedang Merah Cerah (Kiri Tengah) --}}
      <g transform="translate(106, 134) rotate(22.5)">
        <g class="gear-spin-cw">
          <use href="#simmes-cog-right" transform="scale(0.44)" fill="#e11d48" fill-opacity="0.44" />
        </g>
      </g>

      {{-- Gear Merah Tua (Bawah Kiri) --}}
      <g transform="translate(178, 224) rotate(10)">
        <g class="gear-spin-cw">
          <use href="#simmes-cog-right" transform="scale(0.56)" fill="#c8102e" fill-opacity="0.46" />
        </g>
      </g>

      {{-- Gear Merah Rose Kecil (Kanan Bawah) --}}
      <g transform="translate(268, 240) rotate(22.5)">
        <g class="gear-spin-fast">
          <use href="#simmes-cog-right" transform="scale(0.36)" fill="#f43f5e" fill-opacity="0.45" />
        </g>
      </g>

      {{-- Emblem Kunci & Obeng Berwarna di Sisi Kanan --}}
      <g transform="translate(82, 200)">
        <g transform="rotate(-40 32 32)">
          <g class="screwdriver-work">
            <rect x="4" y="24" width="26" height="15" rx="6" fill="#c8102e" opacity="0.45" stroke="#9e0b22" stroke-width="1.5" />
            <rect x="30" y="29" width="32" height="4.5" fill="#475569" opacity="0.48" />
            <polygon points="62,29 70,27.5 70,35 62,33.5" fill="#1e293b" opacity="0.55" />
          </g>
        </g>
        <g transform="rotate(42 32 32)">
          <g class="wrench-work">
            <path d="M12,26 L52,26 C56,21 64,20 69,25 L61,29 L61,34 L69,38 C64,43 56,42 52,37 L12,37 C8,42 0,43 -5,38 L3,34 L3,29 L-5,25 C0,20 8,21 12,26 Z"
                  fill="#64748b" opacity="0.38" stroke="#334155" stroke-width="1.5" stroke-linejoin="round" />
          </g>
        </g>
      </g>
    </svg>
  </div>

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
        @unless ($isTechnicianUser)
          <button type="button" onclick="openPublicReportModal()">Lapor Kerusakan</button>
        @endunless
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
        Pantau mesin pabrik, <span class="accent">lapor lebih cepat.</span>
      </h1>

      <p class="hc-desc">
        Portal login dikhususkan bagi <b>Teknisi</b> dan <b>Manajemen</b>. Karyawan atau operator non-teknisi yang melihat kerusakan mesin secara langsung dapat segera melapor melalui tombol di bawah tanpa perlu login.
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
          <span class="hc-cta-note">Khusus karyawan selain teknisi · Tanpa login</span>
        </div>
      @endif
    </section>

    {{-- KOLOM KANAN: LOGIN PAGE UNTUK TEKNISI & MANAJEMEN --}}
    <section>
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
              <span>Masuk dengan Google (SSO)</span>
            </a>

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
