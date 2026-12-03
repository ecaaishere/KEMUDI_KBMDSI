<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuans', function (Blueprint $table) {
            $table->id();

            // Data dari formulir
            $table->string('tipe', 3)->default('lpj');          // lpj | lak
            $table->string('program_kerja');
            $table->string('departemen')->nullable();
            $table->date('tanggal_pelaksanaan')->nullable();
            $table->string('ketua');
            $table->text('keterangan')->nullable();
            $table->string('berkas_path')->nullable();           // lokasi file di storage/app/private
            $table->string('berkas_nama')->nullable();           // nama asli file saat diunggah

            // Alur verifikasi
            $table->string('status', 12)->default('verifikasi')->index(); // verifikasi | revisi | selesai
            $table->unsignedTinyInteger('tahap')->default(1);    // 1 Sekum, 2 Bendum, 3 Kahim, 4 Komisi DPA
            $table->json('tanggal_tahap')->nullable();           // tanggal tiap tahap selesai (untuk status selesai)

            // Info tambahan per status
            $table->string('catatan_penguji')->nullable();      // contoh: "Bendum (M. Rayhan)"
            $table->text('catatan_revisi')->nullable();
            $table->string('jadwal_sidang')->nullable();
            $table->string('lokasi_sidang')->nullable();
            $table->string('catatan_selesai')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuans');
    }
};
