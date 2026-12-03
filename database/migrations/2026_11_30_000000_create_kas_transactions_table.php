<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kas_transactions', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('description', 160);
            $table->string('related_party', 160)->nullable();
            $table->enum('type', ['in', 'out']);
            $table->unsignedBigInteger('amount');
            $table->timestamps();
            $table->index(['date', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kas_transactions');
    }
};
