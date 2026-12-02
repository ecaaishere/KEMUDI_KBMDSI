
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_revisis', function (Blueprint $table) {
    $table->id();

    $table->foreignId('pengajuan_id')
        ->constrained('pengajuans')
        ->cascadeOnDelete();

    $table->unsignedTinyInteger('tahap');

    $table->string('catatan_penguji');
    $table->text('catatan_revisi');

    $table->string('berkas_lama_path')->nullable();
    $table->string('berkas_baru_path')->nullable();

    $table->timestamp('tanggal_revisi')->useCurrent();
    $table->timestamp('tanggal_upload_ulang')->nullable();

    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_revisis');
    }
};
