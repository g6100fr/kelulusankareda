<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <style>
    body { font-family: sans-serif; background:#f0f4ff; padding: 2rem; }
    .stats { display:flex; gap:1rem; margin-bottom:2rem; }
    .stat { background:#fff; padding:1.2rem; border-radius:14px; flex:1; text-align:center; }
    .stat h3 { font-size:2rem; color:#1a3a6b; }
    .card { background:#fff; border-radius:14px; padding:1.5rem; margin-bottom:1.5rem; }
    h2 { color:#1a3a6b; margin-bottom:1rem; }
    input,select,textarea { width:100%; padding:10px; border:1px solid #ddd; border-radius:8px; margin-bottom:.8rem; }
    button { padding:10px 20px; background:#1a3a6b; color:#fff; border:none; border-radius:8px; cursor:pointer; }
    table { width:100%; border-collapse:collapse; }
    th,td { padding:10px; border:1px solid #e5e7eb; text-align:left; font-size:14px; }
    th { background:#f0f4ff; }
    .badge { padding:3px 10px; border-radius:20px; font-size:12px; font-weight:700; }
    .lulus { background:#d1fae5; color:#065f46; }
    .tidak { background:#fee2e2; color:#991b1b; }
    nav { display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem; }
  </style>
</head>
<body>
  <nav>
    <h1 style="color:#1a3a6b;">⚙️ Admin Panel Kelulusan</h1>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" style="background:#dc2626;">Logout</button>
    </form>
  </nav>

  @if(session('success'))
    <div style="background:#d1fae5;padding:1rem;border-radius:10px;margin-bottom:1rem;color:#065f46;">
      ✅ {{ session('success') }}
    </div>
  @endif

  <!-- Statistik -->
  <div class="stats">
    <div class="stat"><h3>{{ $totalSiswa }}</h3><p>Total Siswa</p></div>
    <div class="stat"><h3 style="color:#059669">{{ $totalLulus }}</h3><p>Lulus</p></div>
    <div class="stat"><h3 style="color:#dc2626">{{ $totalTidak }}</h3><p>Belum Lulus</p></div>
  </div>

  <!-- Jadwal -->
  <div class="card">
    <h2>📅 Atur Jadwal Pengumuman</h2>
    @if($jadwal)
  <p>Jadwal aktif: 
    <strong>{{ \Carbon\Carbon::parse($jadwal->tanggal_mulai)->format('d/m/Y H:i') }}</strong> s/d
    <strong>{{ \Carbon\Carbon::parse($jadwal->tanggal_selesai)->format('d/m/Y H:i') }}</strong>
  </p>
@endif
    <form method="POST" action="{{ route('admin.jadwal.simpan') }}">
      @csrf
      <input type="text" name="nama_kegiatan" placeholder="Nama kegiatan" required>
      <label>Tanggal Mulai: <input type="datetime-local" name="tanggal_mulai" required></label>
      <label>Tanggal Selesai: <input type="datetime-local" name="tanggal_selesai" required></label>
      <button type="submit">💾 Simpan Jadwal</button>
    </form>
  </div>

  <!-- Input Siswa -->
  <div class="card">
    <h2>➕ Tambah Data Siswa</h2>
    <form method="POST" action="{{ route('admin.siswa.simpan') }}">
      @csrf
      <input type="text" name="nisn" placeholder="NISN (10 digit)" maxlength="10" required>
      <input type="text" name="nama" placeholder="Nama lengkap" required>
      <input type="text" name="kelas" placeholder="Kelas (contoh: VI A)" required>
      <select name="status" required>
        <option value="lulus">Lulus</option>
        <option value="tidak_lulus">Belum Lulus</option>
      </select>
      <textarea name="keterangan" placeholder="Keterangan (opsional)" rows="2"></textarea>
      <button type="submit">💾 Tambah Siswa</button>
    </form>
  </div>

  <!-- Tabel Siswa -->
  <div class="card">
    <h2>📋 Data Siswa</h2>
    <table>
      <thead>
        <tr><th>NISN</th><th>Nama</th><th>Kelas</th><th>Status</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        @foreach($siswa as $s)
        <tr>
          <td>{{ $s->nisn }}</td>
          <td>{{ $s->nama }}</td>
          <td>{{ $s->kelas }}</td>
          <td><span class="badge {{ $s->status === 'lulus' ? 'lulus' : 'tidak' }}">
            {{ $s->status === 'lulus' ? 'LULUS' : 'BELUM LULUS' }}</span></td>
          <td>
            <form method="POST" action="{{ route('admin.siswa.hapus', $s->id) }}">
              @csrf @method('DELETE')
              <button type="submit" style="background:#dc2626;padding:5px 12px;"
                onclick="return confirm('Hapus data ini?')">Hapus</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</body>
</html>