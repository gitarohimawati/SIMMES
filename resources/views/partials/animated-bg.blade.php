{{-- LATAR BELAKANG PUTIH DENGAN ANIMASI RODA GIGI MERAH BERLUBANG PUTIH, KUNCI PAS, OBENG & PULSA --}}
<style>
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
  }
  @media (max-width: 640px) {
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
  }
</style>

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
