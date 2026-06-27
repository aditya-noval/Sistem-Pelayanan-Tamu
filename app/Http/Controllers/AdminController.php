<?php

namespace App\Http\Controllers;

use App\Models\JadwalKonsultasi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses Ditolak');
        }

        $jadwal_pending = JadwalKonsultasi::with(['user', 'jenisKonsultasi'])
                        ->where('status', 'pending')
                        ->orderBy('tanggal_konsultasi', 'asc')
                        ->orderBy('jam_konsultasi', 'asc')
                        ->get();
                        
        return view('admin.dashboard', compact('jadwal_pending'));
    }
    public function riwayat()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses Ditolak');
        }

        $riwayat = \App\Models\JadwalKonsultasi::with(['user', 'jenisKonsultasi'])
                        ->whereIn('status', ['disetujui', 'ditolak', 'selesai', 'hadir'])
                        ->orderBy('updated_at', 'desc')
                        ->get();
                        
        return view('admin.riwayat', compact('riwayat'));
    }

public function updateStatus(Request $request, $id)
{
    $jadwal = JadwalKonsultasi::findOrFail($id);
    
    $jadwal->status = $request->status;
    $jadwal->catatan_admin = $request->catatan_admin;

    // LOGIKA ANTRIAN: Hanya jika disetujui dan belum punya nomor
    if ($request->status == 'disetujui') {
        if (is_null($jadwal->no_antrean)) {
            // Reset per hari: Filter berdasarkan tanggal konsultasi yang sama
            $lastAntrean = JadwalKonsultasi::where('tanggal_konsultasi', $jadwal->tanggal_konsultasi)
                                           ->where('status', 'disetujui')
                                           ->max('no_antrean');
            
            $jadwal->no_antrean = ($lastAntrean ?? 0) + 1;
        }
    } else {
        // Jika status diubah jadi selain disetujui (misal ditolak), reset nomornya
        $jadwal->no_antrean = null;
    }

    $jadwal->save();

    return back()->with('success', 'Status berhasil diperbarui!');
}
}