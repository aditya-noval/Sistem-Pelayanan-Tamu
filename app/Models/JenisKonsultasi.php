<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisKonsultasi extends Model
{
    // Mengizinkan kolom ini diisi data
    protected $fillable = ['nama_konsultasi', 'deskripsi'];

    // Relasi: Satu jenis konsultasi (misal Pranikah) bisa dimiliki banyak jadwal
    public function jadwalKonsultasi(): HasMany
    {
        return $this->hasMany(JadwalKonsultasi::class);
    }
}