<?php

namespace App\Http\Controllers;

use App\Models\JadwalKonsultasi;
use App\Models\JenisKonsultasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class JadwalKonsultasiController extends Controller
{
    public function updateFoto(Request $request)
{
    $request->validate([
        'foto_profil' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
    ]);

    $user = auth()->user();

    if ($request->hasFile('foto_profil')) {
        // Hapus foto lama jika ada
        if ($user->foto_profil) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($user->foto_profil);
        }

        // Simpan foto baru
        $path = $request->file('foto_profil')->store('profile_photos', 'public');
        
        $user->foto_profil = $path;
        $user->save();
    }

    return back()->with('success', 'Foto profil berhasil diperbarui!');
}
    public function index()
    {
        $jenis_konsultasi = JenisKonsultasi::all();
        $riwayat = JadwalKonsultasi::where('user_id', Auth::id())
                                    ->latest()
                                    ->get();
        
        return view('dashboard', compact('jenis_konsultasi', 'riwayat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_konsultasi_id' => 'required|exists:jenis_konsultasis,id',
            'tanggal_konsultasi' => 'required|date',
            'jam_konsultasi' => 'required',
            'keperluan' => 'required|string|max:500',
        ]);

        JadwalKonsultasi::create([
            'user_id' => Auth::id(),
            'jenis_konsultasi_id' => $request->jenis_konsultasi_id,
            'tanggal_konsultasi' => $request->tanggal_konsultasi,
            'jam_konsultasi' => $request->jam_konsultasi,
            'keperluan' => $request->keperluan,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Jadwal berhasil diajukan! Silakan tunggu konfirmasi Admin.');
    }

    // FUNGSI BARU: Untuk memproses scan QR Code dari warga
    public function prosesCheckIn($token)
    {
        // Mencari jadwal berdasarkan token unik yang ada di QR Code
        $jadwal = JadwalKonsultasi::where('check_in_token', $token)->firstOrFail();

        // Validasi: Pastikan hanya status 'disetujui' yang bisa check-in
        if ($jadwal->status === 'disetujui') {
            $jadwal->update(['status' => 'hadir']);
            
            // Memberikan feedback ke warga setelah scan
            return "Selamat Datang! Check-in berhasil. Status Anda telah berubah menjadi 'Hadir'. Silakan menuju loket layanan.";
        }
        
        // Jika status sudah 'hadir' atau status lainnya
        if ($jadwal->status === 'hadir') {
            return "Anda sudah melakukan check-in sebelumnya.";
        }

        return "Antrean tidak valid atau belum disetujui oleh Admin.";
    }
}