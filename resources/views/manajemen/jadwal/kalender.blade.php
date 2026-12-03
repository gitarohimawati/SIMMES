@extends('layouts.manager')
@section('title', 'Kalender Maintenance')
@section('content')
<div class="top">
  <div>
    <h1>Kalender Maintenance</h1>
    <p class="muted small">Tampilan kalender jadwal pemeliharaan mesin bulanan.</p>
  </div>
</div>
@include('manajemen.jadwal._tabs')
@php
  $lead = $month->dayOfWeekIso - 1;           // kolom kosong sebelum tanggal 1 (Senin = 0)
  $days = $month->daysInMonth;
  $cells = ceil(($lead + $days) / 7) * 7;
  $tone = ['selesai' => 'c-selesai', 'terlambat' => 'c-terlambat', 'terjadwal' => 'c-sedang', 'dikerjakan' => 'c-sedang'];
@endphp
<div class="layout-cal">
  <div class="card">
    <div class="row between" style="margin-bottom:14px">
      <div class="row">
        <a class="btn" href="{{ route('manajemen.jadwal.kalender', ['bulan' => $month->copy()->subMonth()->format('Y-m')]) }}">←</a>
        <a class="btn" href="{{ route('manajemen.jadwal.kalender', ['bulan' => $month->copy()->addMonth()->format('Y-m')]) }}">→</a>
      </div>
      <h2 style="margin:0">{{ $month->translatedFormat('F Y') }}</h2>
      <span class="small muted">Hari ini: {{ now()->translatedFormat('j M') }}</span>
    </div>
    <div class="cal">
      @foreach (['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $h)<div class="h">{{ $h }}</div>@endforeach
      @for ($i = 0; $i < $cells; $i++)
        @php
          $d = $i - $lead + 1;
          $ok = $d >= 1 && $d <= $days;
          $dayEvents = $ok ? ($byDay[$d] ?? collect()) : collect();
          $dayCount = $dayEvents->count();
          $dayPayload = $dayEvents->map(function ($ev) {
              return [
                  'task'         => $ev->task,
                  'machine_code' => $ev->machine?->code ?? '-',
                  'machine_name' => $ev->machine?->name ?? 'Mesin',
                  'status'       => $ev->display_status,
                  'url'          => route('manajemen.mesin.show', [$ev->machine, 'from' => 'kalender']),
              ];
          })->values();
        @endphp
        <div class="d {{ !$ok ? 'off' : '' }} {{ $ok && $month->copy()->day($d)->isToday() ? 'today' : '' }}">
          @if ($ok)
            <span>{{ $d }}</span>
            @if ($dayCount > 2)
              <button type="button"
                      class="ev c-terjadwal"
                      data-day-label="{{ $month->copy()->day($d)->translatedFormat('d F Y') }}"
                      data-events="{{ json_encode($dayPayload) }}"
                      onclick="openCalDayModal(this.dataset.dayLabel, JSON.parse(this.dataset.events))"
                      style="width:100%;border:1px solid #fecdd3;background:#fff1f2;color:#b1002c;cursor:pointer;text-align:center;font-size:16px;font-weight:800;padding:10px 6px;margin-top:8px"
                      title="Klik untuk melihat daftar perbaikan tanggal {{ $d }}">
                {{ $dayCount }}
              </button>
            @else
              @foreach ($dayEvents as $e)
                <a class="ev {{ $tone[$e->display_status] ?? 'c-sedang' }}" href="{{ route('manajemen.mesin.show', [$e->machine, 'from' => 'kalender']) }}">{{ $e->task }} {{ $e->machine->code }}</a>
              @endforeach
            @endif
          @endif
        </div>
      @endfor
    </div>
  </div>
  <div>
    <div class="card" style="margin-bottom:18px">
      <h3>Notifikasi Bulan Ini</h3>
      @forelse ($items as $e)
        @php $dd = (int) now()->startOfDay()->diffInDays($e->due_date, false); @endphp
        <div class="row between" style="padding:10px 0;border-top:1px solid var(--line)">
          <div><b class="small">{{ $e->due_date->translatedFormat('j M') }} · {{ $e->task }} · {{ $e->machine->code }}</b>
            <div class="tiny">{{ $e->status === 'selesai' ? 'Selesai dikerjakan' : ($dd < 0 ? 'Terlambat '.abs($dd).' hari' : ($dd <= 7 ? 'Pengingat H-'.$dd.' aktif' : 'Pengingat H-7 dijadwalkan '.$e->due_date->copy()->subDays(7)->translatedFormat('j M'))) }}</div></div>
          @include('partials.chip', ['v' => $e->display_status])
        </div>
      @empty <div class="empty">Tidak ada jadwal bulan ini.</div> @endforelse
    </div>
    <div class="card">
      <h3>Aturan notifikasi</h3>
      <div class="muted">H-7 dan H-1: teknisi (WA/email)<br>Hari-H: teknisi<br>Terlambat: teknisi dan manager</div>
    </div>
  </div>
</div>

{{-- Modal Daftar Jadwal Harian saat jumlah > 2 --}}
<div id="calDayModal" class="quick-modal-backdrop" style="display:none;z-index:99999" onclick="if(event.target===this) closeCalDayModal()">
  <div class="quick-modal-card" style="width:min(460px, 100%)" onclick="event.stopPropagation()">
    <div style="padding:16px 20px;background:#fff6f7;border-bottom:1px solid var(--rose200);display:flex;align-items:center;justify-content:space-between;gap:12px">
      <div>
        <h3 id="calDayTitle" style="margin:0;font-size:16px;font-weight:800;color:var(--r800)">Jadwal Tanggal</h3>
        <span id="calDayCountSub" class="tiny muted"></span>
      </div>
      <button type="button" onclick="closeCalDayModal()" aria-label="Tutup" style="width:32px;height:32px;border-radius:8px;border:1px solid var(--line);background:#fff;cursor:pointer">✕</button>
    </div>
    <div id="calDayBody" style="padding:16px 20px;display:grid;gap:10px;max-height:65vh;overflow-y:auto"></div>
  </div>
</div>

<script>
function openCalDayModal(dayLabel, events) {
  const modal = document.getElementById('calDayModal');
  const title = document.getElementById('calDayTitle');
  const sub = document.getElementById('calDayCountSub');
  const body = document.getElementById('calDayBody');
  if (!modal || !body) return;

  if (title) title.textContent = dayLabel;
  if (sub) sub.textContent = `${events.length} jadwal perbaikan / pemeliharaan`;
  body.innerHTML = '';

  events.forEach(ev => {
    const a = document.createElement('a');
    a.href = ev.url;
    a.style.cssText = 'display:flex;justify-content:space-between;align-items:center;gap:10px;padding:10px 12px;border:1px solid var(--line);border-radius:12px;text-decoration:none;color:var(--ink);background:#fafafa';
    a.innerHTML = `
      <div>
        <b style="font-size:13.5px;display:block">${ev.task}</b>
        <span class="tiny muted">${ev.machine_code} · ${ev.machine_name}</span>
      </div>
      <span class="chip c-${ev.status === 'selesai' ? 'selesai' : (ev.status === 'terlambat' ? 'terlambat' : 'terjadwal')}" style="font-size:11px;text-transform:capitalize">${ev.status}</span>
    `;
    body.appendChild(a);
  });

  modal.style.display = 'flex';
  document.body.style.overflow = 'hidden';
}
function closeCalDayModal() {
  const modal = document.getElementById('calDayModal');
  if (modal) {
    modal.style.display = 'none';
    document.body.style.overflow = '';
  }
}
</script>
@endsection
