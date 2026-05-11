<?php
namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        return redirect()->route('login');
    }

    public function dashboard()
    {
        $totalSiswa = Siswa::count();
        $totalLulus = Siswa::where('status', 'lulus')->count();
        $totalTidak = Siswa::where('status', 'tidak_lulus')->count();
        $jadwal = Jadwal::where('aktif', true)->first();
        $siswa = Siswa::orderBy('kelas')->get();
        return view('admin.dashboard', compact('totalSiswa', 'totalLulus', 'totalTidak', 'jadwal', 'siswa'));
    }

    public function simpanSiswa(Request $request)
    {
        $request->validate([
            'nisn' => 'required|digits:10|unique:siswa,nisn',
            'nama' => 'required|string|max:100',
            'kelas' => 'required|string|max:10',
            'status' => 'required|in:lulus,tidak_lulus',
            'keterangan' => 'nullable|string',
        ]);
        Siswa::create($request->all());
        return back()->with('success', 'Data siswa berhasil disimpan!');
    }

    public function hapusSiswa($id)
    {
        Siswa::findOrFail($id)->delete();
        return back()->with('success', 'Data siswa dihapus.');
    }

    public function simpanJadwal(Request $request)
    {
        $request->validate([
            'nama_kegiatan' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
        ]);
        Jadwal::query()->update(['aktif' => false]);
        Jadwal::create([
            'nama_kegiatan' => $request->nama_kegiatan,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'aktif' => true,
        ]);
        return back()->with('success', 'Jadwal berhasil disimpan!');
    }
}