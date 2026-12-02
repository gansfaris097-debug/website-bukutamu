<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tamu', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 8)->unique();
            $table->string('nama', 100);
            $table->string('telepon', 20);
            $table->string('email', 100)->nullable();
            $table->string('instansi', 150);
            $table->string('tujuan', 100);
            $table->text('keperluan');
            $table->string('foto_path')->nullable();
            $table->string('tanda_tangan_path')->nullable();
            $table->timestamp('check_in_at');
            $table->timestamp('check_out_at')->nullable();
            $table->timestamps();
            $table->index('check_in_at');
            $table->index('tujuan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tamu');
    }
};
