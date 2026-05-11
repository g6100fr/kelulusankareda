<?php
namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use Carbon\Carbon;

class KelulusanController extends Controller
{
    public function index()
    {
        $jadwal = Jadwal::where('aktif', true)->first();
        $now = Carbon::now();
        $status_jadwal = 'tutup';

        if ($jadwal) {
            if ($now->between($jadwal->tanggal_mulai, $jadwal->tanggal_selesai)) {
                $status_jadwal = 'buka';
            } elseif ($now < $jadwal->tanggal_mulai) {
                $status_jadwal = 'belum';
            }
        }

        return view('home', compact('jadwal', 'status_jadwal'));
    }

    public function cek(Request $request)
    {
        $request->validate(['nisn' => 'required|digits:10']);

        $jadwal = Jadwal::where('aktif', true)->first();
        $now = Carbon::now();

        if (!$jadwal || !$now->between($jadwal->tanggal_mulai, $jadwal->tanggal_selesai)) {
            return response()->json(['error' => 'Pengumuman belum/sudah tidak aktif.'], 403);
        }

        $siswa = Siswa::where('nisn', $request->nisn)->first();

        if (!$siswa) {
            return response()->json(['found' => false, 'message' => 'NISN tidak ditemukan.']);
        }

        return response()->json([
            'found' => true,
            'nama' => $siswa->nama,
            'kelas' => $siswa->kelas,
            'status' => $siswa->status,
            'keterangan' => $siswa->keterangan,
        ]);
    }
}