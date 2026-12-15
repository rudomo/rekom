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
        Schema::create('unitattrs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id');
            // $table->string('uuid')->nullable();
            $table->string('alamat')->nullable();
            $table->string('kodepos')->nullable();
            $table->string('telp')->nullable();
            $table->string('website')->nullable();
            $table->string('email')->nullable();
            $table->string('kode')->nullable();
            $table->string('kepala')->nullable();
            $table->string('pangkat')->nullable();
            $table->string('nip')->nullable();
            $table->string('st_kepala')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unitattrs');
    }
};
