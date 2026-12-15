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
        Schema::create('templates', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->nullable();
            $table->string('nama')->nullable();
            $table->string('sumberdana_id')->nullable();
            $table->foreignId('master_id')->nullable();
            $table->string('file')->nullable();
            $table->string('url')->nullable();
            $table->text('paragrafatas')->nullable();
            $table->text('paragrafbawah')->nullable();
            $table->string('ver1')->nullable();
            $table->string('jabver1')->nullable();
            $table->string('ver2')->nullable();
            $table->string('jabver2')->nullable();
            // $table->tinyInteger('status')->nullable(); //1 aktif, 0 non aktif
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('templates');
    }
};
