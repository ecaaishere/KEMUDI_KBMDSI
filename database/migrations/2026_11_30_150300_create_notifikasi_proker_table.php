<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifikasi_proker', function (Blueprint $table) {
            $table->id();

            $table->foreignId('program_kerja_id')
                ->constrained('program_kerja')
                ->cascadeOnDelete();

            $table->string('pelaku_nama')->default('Anggota KBMDSI');
            $table->string('divisi');
            $table->unsignedInteger('progres_sebelum')->nullable();
            $table->unsignedInteger('progres_sesudah');
            $table->text('pesan');
            $table->boolean('dibaca')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi_proker');
    }
};