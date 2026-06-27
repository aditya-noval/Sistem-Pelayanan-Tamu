<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\JenisKonsultasi;
use App\Models\JadwalKonsultasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class KuaSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin KUA
        $admin = User::create([
            'name' => 'Admin KUA Bandung Kulon',
            'email' => 'admin@kua.com',
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        // 2. Buat Akun Warga
        $warga = User::create([
            'name' => 'Aditya Warga',
            'email' => 'warga@kua.com',
            'role' => 'warga',
            'password' => Hash::make('password123'),
        ]);

        // 3. Buat Data Jenis Layanan Konsultasi (Sesuai Permintaan)
        $kategori = [
            ['nama_konsultasi' => 'Konsultasi Pranikah', 'deskripsi' => 'Bimbingan berkas dan kesiapan nikah.'],
            ['nama_konsultasi' => 'Bimbingan Perkawinan', 'deskripsi' => 'Konseling keluarga & rumah tangga.'],
            ['nama_konsultasi' => 'Pembuatan Rekomendasi (Pengantar)', 'deskripsi' => 'Layanan surat pengantar atau rekomendasi KUA.'],
            ['nama_konsultasi' => 'Legalisir Buku Nikah', 'deskripsi' => 'Layanan legalisasi dokumen buku nikah.'],
        ];

        foreach ($kategori as $item) {
            JenisKonsultasi::create($item);
        }

        // 4. Buat Dummy Riwayat Pengajuan
        // ID 1: Konsultasi Pranikah
        JadwalKonsultasi::create([
            'user_id' => $warga->id,
            'jenis_konsultasi_id' => 1, 
            'tanggal_konsultasi' => Carbon::now()->addDays(2)->format('Y-m-d'),
            'jam_konsultasi' => '09:00:00',
            'keperluan' => 'Ingin bertanya syarat pendaftaran nikah untuk beda kecamatan.',
            'status' => 'pending'
        ]);

        // ID 3: Pembuatan Rekomendasi (Pengantar)
        JadwalKonsultasi::create([
            'user_id' => $warga->id,
            'jenis_konsultasi_id' => 3, 
            'tanggal_konsultasi' => Carbon::now()->addDays(5)->format('Y-m-d'),
            'jam_konsultasi' => '13:30:00',
            'keperluan' => 'Permohonan surat pengantar rekomendasi nikah.',
            'status' => 'disetujui',
            'catatan_admin' => 'Jadwal disetujui. Harap bawa fotokopi KTP dan KK.'
        ]);
    }
}