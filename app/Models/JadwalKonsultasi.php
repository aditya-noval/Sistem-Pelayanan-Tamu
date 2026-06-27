<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalKonsultasi extends Model
{
    // Mengizinkan semua kolom utama ini diisi data
    protected $fillable = [
        'user_id', 
        'jenis_konsultasi_id', 
        'tanggal_konsultasi', 
        'jam_konsultasi', 
        'keperluan', 
        'status', 
        'catatan_admin'
    ];

    // Relasi balik: Jadwal ini milik satu User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi balik: Jadwal ini termasuk dalam satu Jenis Konsultasi
    public function jenisKonsultasi(): BelongsTo
    {
        return $this->belongsTo(JenisKonsultasi::class);
    }
}