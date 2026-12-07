<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel posko.
     */
    public function up(): void
    {
        Schema::create('posko', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('alamat');
            $table->string('wilayah');
            $table->string('jenis_bencana');
            $table->integer('kapasitas');
            $table->string('status')->default('aktif');
            $table->string('penanggung_jawab');
            $table->string('telepon');
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel posko.
     */
    public function down(): void
    {
        Schema::dropIfExists('posko');
    }
};
