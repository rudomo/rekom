<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengajuans', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->nullable();
            $table->foreignId('user_id')->nullable();
            $table->foreignId('unit_id')->nullable();
            $table->foreignId('sumberdana_id')->nullable();
            $table->foreignId('bidang_id')->nullable();
            $table->string('judul')->nullable();
            $table->string('nomor')->nullable();
            $table->bigInteger('nilai')->nullable();
            $table->string('dlmhuruf')->nullable();
            $table->string('tahun_anggaran')->nullable();
            $table->enum('status', ['draft', 'dikirim', 'diperiksa', 'disetujui', 'selesai', 'ditolak', 'revisi']);
            $table->text('catatan')->nullable();
            $table->string('file')->nullable();
            $table->string('notif')->nullable();
            $table->year('tahun')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuans');
    }
};
