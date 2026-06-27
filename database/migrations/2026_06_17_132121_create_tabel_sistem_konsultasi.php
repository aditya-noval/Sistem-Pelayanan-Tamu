<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Buat tabel jenis_konsultasi DULUAN
        Schema::create('jenis_konsultasis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_konsultasi');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        // 2. BARU buat tabel jadwal_konsultasi setelahnya
        Schema::create('jadwal_konsultasis', function (Blueprint $table) {
            $table->id();
            // Referensi ke user
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            // Referensi ke jenis_konsultasi yang baru saja dibuat di atas
            $table->foreignId('jenis_konsultasi_id')->constrained('jenis_konsultasis')->onDelete('cascade');
            
            $table->date('tanggal_konsultasi');
            $table->time('jam_konsultasi');
            $table->text('keperluan');
            $table->enum('status', ['pending', 'disetujui', 'ditolak', 'selesai'])->default('pending');
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Saat rollback, hapus dari bawah ke atas
        Schema::dropIfExists('jadwal_konsultasis');
        Schema::dropIfExists('jenis_konsultasis');
    }
};