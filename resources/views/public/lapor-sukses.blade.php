<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
  <meta name="theme-color" content="#b1002c">
  <title>Laporan Terkirim · SIMMES</title>
  <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v=2">
  <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
  <link rel="apple-touch-icon" href="{{ asset('images/favicon.png') }}?v=2">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/simmes.css') }}?v={{ filemtime(public_path('css/simmes.css')) }}">
</head>
<body style="background:#f8f6f6;min-height:100vh;padding:32px 16px;display:flex;align-items:center;justify-content:center">
  <div style="width:100%;max-width:520px;text-align:center">
    <div class="okbig">@include('partials.icon', ['n' => 'check'])</div>
    <h1 style="font-size:26px;font-weight:800;margin:0 0 8px">Laporan Kerusakan Terkirim</h1>
    <p class="muted" style="margin:0 0 22px">Laporan Anda sudah masuk ke sistem Teknisi dan Manajemen untuk segera ditindaklanjuti.</p>

    <div class="card" style="text-align:left;padding:20px 24px;margin-bottom:20px;display:grid;gap:10px">
      <div class="row between"><span class="muted">Kode Tiket</span><span class="badge-code" style="font-size:14px">{{ $ticket->code }}</span></div>
      <div class="row between"><span class="muted">Mesin</span><b>{{ $ticket->machine?->label ?? '-' }}</b></div>
      <div class="row between"><span class="muted">Pelapor</span><b>{{ $ticket->reporter_display }} ({{ $ticket->reporter_department }})</b></div>
      @if ($ticket->reporter_notes)
        <div>
          <span class="muted small" style="display:block">Keterangan Pelapor</span>
          <b class="small">{{ $ticket->reporter_notes }}</b>
        </div>
      @endif
      <div class="row between"><span class="muted">Urgensi</span>@include('partials.chip', ['v' => $ticket->urgency])</div>
      <div class="row between"><span class="muted">SLA Perbaikan</span><b>{{ $ticket->due_at ? $ticket->sla_display : 'Menunggu estimasi Teknisi / Manajemen' }}</b></div>
      <div class="row between"><span class="muted">Status</span>@include('partials.chip', ['v' => $ticket->display_status])</div>
    </div>

    <div style="display:grid;gap:10px">
      <a class="btn primary block" style="justify-content:center" href="{{ route('home') }}">
        &larr; Kembali ke Beranda SIMMES
      </a>
      @unless (auth()->check() && auth()->user()->isTeknisi())
        <a class="btn block" style="justify-content:center" href="{{ route('public.lapor') }}">
          🚨 Laporkan Kerusakan Mesin Lain
        </a>
      @endunless
    </div>
  </div>
</body>
</html>
