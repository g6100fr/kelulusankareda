<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Pengumuman Kelulusan</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Nunito:wght@400;700;800&display=swap" rel="stylesheet">
  <style>
    /* Salin seluruh CSS dari preview di atas */
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Nunito', sans-serif; min-height: 100vh;
      background: linear-gradient(135deg, #1a3a6b 0%, #0f5ea3 50%, #1a3a6b 100%); }
    /* ... (tambahkan seluruh CSS dari widget demo di atas) */
  </style>
</head>
<body>
  <div style="text-align:center; padding: 2rem 1rem;">
    <!-- LOGO -->
    <img src="{{ asset('images/logo.png') }}" 
         alt="Logo Sekolah" 
         style="width:90px; height:90px; object-fit:contain; margin-bottom:0.8rem; filter:drop-shadow(0 4px 8px rgba(0,0,0,0.3));">
    <h1 style="color:#fff; font-family:'Poppins',sans-serif;">Pengumuman Kelulusan</h1>
    <p style="color:#a0c4f1;">{{ config('app.name') }} · Tahun Ajaran 2025/2026</p>

    @if($status_jadwal === 'buka')
      <div id="formCard" style="background:#fff; border-radius:20px; max-width:480px; margin:2rem auto; padding:2rem;">
        <h2 style="color:#1a3a6b; margin-bottom:1rem;">Cek Status Kelulusan</h2>
        <input type="text" id="nisn" maxlength="10" placeholder="Masukkan NISN (10 digit)"
          style="width:100%; padding:14px; border:2px solid #e5e7eb; border-radius:12px; font-size:15px; margin-bottom:1rem;">
        <button onclick="cekKelulusan()"
          style="width:100%; padding:14px; background:#1a3a6b; color:#fff; border:none; border-radius:12px; font-size:15px; cursor:pointer;">
          🔍 Cek Kelulusan
        </button>
        <div id="result" style="margin-top:1rem;"></div>
      </div>
    @elseif($status_jadwal === 'belum')
      <div style="background:rgba(255,255,255,.15); border-radius:14px; padding:1.5rem; max-width:400px; margin:2rem auto; color:#fff;">
        🔒 Pengumuman belum dibuka<br>
        <small>Dibuka: {{ $jadwal->tanggal_mulai->format('d F Y, H:i') }}</small>
      </div>
    @else
      <div style="background:rgba(255,255,255,.15); border-radius:14px; padding:1.5rem; max-width:400px; margin:2rem auto; color:#fff;">
        🔒 Masa pengumuman telah berakhir
      </div>
    @endif
  </div>

  <script>
  function cekKelulusan() {
    const nisn = document.getElementById('nisn').value.trim();
    if (nisn.length !== 10 || !/^\d+$/.test(nisn)) {
      alert('NISN harus 10 digit angka'); return;
    }
    fetch('{{ route("cek") }}', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
      },
      body: JSON.stringify({ nisn })
    })
    .then(r => r.json())
    .then(data => {
      const el = document.getElementById('result');
      if (!data.found) {
        el.innerHTML = '<div style="background:#fef9c3;padding:1rem;border-radius:12px;">❓ NISN tidak ditemukan</div>';
      } else if (data.status === 'lulus') {
        el.innerHTML = `<div style="background:#d1fae5;padding:1rem;border-radius:12px;">🎓 <strong>${data.nama}</strong><br>✅ DINYATAKAN LULUS, Untuk mendapatkan Surat Keterangan Lulus (SKL) harap menghubungi Mas Arman pada jam kerja</div>`;
      } else {
        el.innerHTML = `<div style="background:#fee2e2;padding:1rem;border-radius:12px;">📋 <strong>${data.nama}</strong><br>❌ BELUM LULUS<br><small>${data.keterangan||''}</small></div>`;
      }
    });
  }
  </script>
</body>
</html>