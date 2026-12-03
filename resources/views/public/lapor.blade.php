<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
  <meta name="theme-color" content="#c8102e">
  <title>Lapor Kerusakan Mesin · SIMMES</title>
  <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v=2">
  <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
  <link rel="apple-touch-icon" href="{{ asset('images/favicon.png') }}?v=2">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/simmes.css') }}?v={{ filemtime(public_path('css/simmes.css')) }}">
</head>
<body style="background:#f8fafc;min-height:100vh">

  <header style="background:#fff;border-bottom:1px solid #f1f5f9">
    <div style="max-width:780px;margin:0 auto;padding:14px 20px;display:flex;align-items:center;justify-content:space-between;gap:12px">
      <a href="{{ route('home') }}" style="display:inline-flex;align-items:center;gap:10px;text-decoration:none;color:var(--ink);font-weight:800;font-size:18px">
        <span style="width:32px;height:32px;border-radius:9px;background:#0f172a;color:#fff;display:grid;place-items:center;font-size:15px">S</span>
        <span>SIM<span style="color:#c8102e">MES</span></span>
      </a>
      <a href="{{ route('home') }}" class="btn" style="padding:8px 14px;font-size:13px">&larr; Kembali ke Beranda</a>
    </div>
  </header>

  <main style="max-width:780px;margin:24px auto 48px;padding:0 16px">
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:20px;box-shadow:0 16px 40px -20px rgba(15,23,42,0.14);overflow:hidden">
      <div style="padding:20px 24px;background:#fff6f7;border-bottom:1px solid var(--rose200);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
        <div>
          <h1 style="margin:0;font-size:20px;font-weight:800;color:var(--r800)">🚨 Formulir Lapor Kerusakan Mesin</h1>
          <p class="tiny muted" style="margin:4px 0 0">Tanpa perlu login. Laporan langsung tampil di halaman Teknisi &amp; Manajemen beserta keterangannya.</p>
        </div>
        <span class="chip" style="background:#f0fdf4;color:#15803d;font-size:11px;font-weight:700">Laporan Publik</span>
      </div>

      <div style="padding:22px 24px">
        @if ($errors->any())
          <div class="flash bad" style="margin-bottom:16px">
            <div style="flex:1">
              <b>Periksa kembali isian formulir:</b>
              <ul style="margin:6px 0 0;padding-left:18px;font-size:13px;font-weight:500">
                @foreach ($errors->all() as $err)
                  <li>{{ $err }}</li>
                @endforeach
              </ul>
            </div>
          </div>
        @endif

        <form method="POST" action="{{ route('public.lapor.store') }}" enctype="multipart/form-data">
          @csrf

          <div style="background:#f8fafc;border:1px solid var(--line);border-radius:14px;padding:16px;margin-bottom:16px">
            <b style="font-size:13.5px;color:var(--r800);display:block;margin-bottom:12px">1. Identitas &amp; Keterangan Pelapor</b>

            <div class="grid g2" style="gap:12px;align-items:end">
              <div>
                <label class="f" style="margin-top:0">Nama Pelapor <span style="color:var(--r600)">*</span></label>
                <input class="input" name="reporter_name" value="{{ old('reporter_name') }}" required autofocus>
                @error('reporter_name') <div class="err">{{ $message }}</div> @enderror
              </div>
              <div>
                <label class="f" style="margin-top:0">Bagian / Divisi / Line <span style="color:var(--r600)">*</span></label>
                <input class="input" name="reporter_department" value="{{ old('reporter_department') }}" required>
                @error('reporter_department') <div class="err">{{ $message }}</div> @enderror
              </div>
            </div>

            <div class="grid g2" style="gap:12px;margin-top:12px;align-items:end">
              <div>
                <label class="f" style="margin-top:0">No. HP / WhatsApp <span class="tiny muted">(opsional)</span></label>
                <input class="input" type="tel" name="reporter_contact" value="{{ old('reporter_contact') }}">
                @error('reporter_contact') <div class="err">{{ $message }}</div> @enderror
              </div>
              <div>
                <label class="f" style="margin-top:0">Keterangan Tambahan <span class="tiny muted">(opsional)</span></label>
                <input class="input" name="reporter_notes" value="{{ old('reporter_notes') }}">
                @error('reporter_notes') <div class="err">{{ $message }}</div> @enderror
              </div>
            </div>
          </div>

          <div style="background:#ffffff;border:1px solid var(--line);border-radius:14px;padding:16px">
            <b style="font-size:13.5px;color:var(--r800);display:block;margin-bottom:12px">2. Data Mesin &amp; Keluhan Kerusakan</b>

            @include('partials.machine-picker', [
              'currentMachineId'   => $selectedMachine?->id,
              'currentMachineName' => $selectedMachine?->name,
              'currentMachineCode' => $selectedMachine?->code,
              'currentMachineLoc'  => $selectedMachine?->location,
              'currentMachineCat'  => $selectedMachine?->category,
              'currentMachineType' => $selectedMachine?->model,
            ])

            <label class="f" style="margin-top:14px">Keluhan / Gejala Kerusakan Mesin <span style="color:var(--r600)">*</span></label>
            <textarea class="textarea" name="complaint" rows="3" required>{{ old('complaint') }}</textarea>
            @error('complaint') <div class="err">{{ $message }}</div> @enderror

            <label class="f">Tingkat Urgensi <span style="color:var(--r600)">*</span></label>
            <div class="urg">
              @foreach (['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi'] as $v => $l)
                <label><input type="radio" name="urgency" value="{{ $v }}" @checked(old('urgency', 'sedang') === $v)><span>{{ $l }}</span></label>
              @endforeach
            </div>
            @error('urgency') <div class="err">{{ $message }}</div> @enderror

            <label class="f" style="margin-top:14px">Foto atau Video Kerusakan <span class="tiny muted">(opsional)</span></label>
            <label class="dash" for="pub-file-input" style="min-height:86px;cursor:pointer">
              <span id="pub-file-label">📷 Pilih foto / video kendala</span>
              <input id="pub-file-input" type="file" name="files[]" accept="image/*,video/*" multiple hidden>
            </label>
            <div id="pub-preview-grid" style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:10px"></div>
          </div>

          <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:22px">
            <a href="{{ route('home') }}" class="btn" style="padding:11px 18px">Batal</a>
            <button type="submit" class="btn primary" style="padding:11px 24px;font-size:14px;font-weight:800">
              Kirim Laporan Kerusakan
            </button>
          </div>
        </form>
      </div>
    </div>
  </main>

  <script>
    (function () {
      const fileInput = document.getElementById('pub-file-input');
      const fileLabel = document.getElementById('pub-file-label');
      const previewGrid = document.getElementById('pub-preview-grid');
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
  </script>
</body>
</html>
