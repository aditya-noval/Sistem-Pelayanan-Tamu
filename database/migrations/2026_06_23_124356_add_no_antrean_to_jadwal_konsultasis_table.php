<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::table('jadwal_konsultasis', function (Blueprint $table) {
        // Menambahkan kolom no_antrean (integer agar bisa diurutkan)
        $table->integer('no_antrean')->nullable()->after('status');
    });
}

public function down(): void
{
    Schema::table('jadwal_konsultasis', function (Blueprint $table) {
        $table->dropColumn('no_antrean');
    });
}
};
