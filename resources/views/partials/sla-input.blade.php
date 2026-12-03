@php
  $slaUid = $slaUid ?? 'main';
  $existingDue = old('due_at', isset($currentDueAt) && $currentDueAt ? $currentDueAt->format('Y-m-d\TH:i') : '');
  $isUnpredictable = (bool) old('sla_unpredictable', $defaultUnpredictable ?? false);
@endphp
<div style="background:#fff9fa;border:1px solid var(--rose200);border-radius:14px;padding:12px 14px;margin-top:14px">
  <label class="f" style="margin:0 0 8px">SLA Waktu Perbaikan</label>
  <label style="display:flex;align-items:center;gap:9px;font-size:13px;font-weight:600;color:var(--ink);cursor:pointer">
    <input type="checkbox" id="sla_unpredictable_{{ $slaUid }}" name="sla_unpredictable" value="1" @checked($isUnpredictable) style="width:17px;height:17px;accent-color:#b1002c">
    <span>Belum bisa diprediksi (waktu perbaikan menyesuaikan kondisi mesin)</span>
  </label>
  <div id="sla_wrap_{{ $slaUid }}" style="margin-top:10px">
    <label class="f" style="margin:0 0 6px;font-size:12.5px">Target Batas Waktu Perbaikan (Tanggal &amp; Jam)</label>
    <input class="input" type="datetime-local" id="sla_due_at_{{ $slaUid }}" name="due_at" value="{{ $existingDue }}">
    <span class="tiny muted" style="display:block;margin-top:4px">Tentukan target batas selesai, atau centang opsi di atas jika estimasi perbaikan tidak dapat diprediksi.</span>
  </div>
  @error('due_at') <div class="err">{{ $message }}</div> @enderror
</div>
<script>
(function () {
  const cb = document.getElementById('sla_unpredictable_{{ $slaUid }}');
  const wrap = document.getElementById('sla_wrap_{{ $slaUid }}');
  const input = document.getElementById('sla_due_at_{{ $slaUid }}');
  function sync() {
    if (!cb || !wrap || !input) return;
    if (cb.checked) {
      wrap.style.opacity = '0.45';
      input.disabled = true;
      input.value = '';
    } else {
      wrap.style.opacity = '1';
      input.disabled = false;
    }
  }
  if (cb) {
    cb.addEventListener('change', sync);
    sync();
  }
})();
</script>
