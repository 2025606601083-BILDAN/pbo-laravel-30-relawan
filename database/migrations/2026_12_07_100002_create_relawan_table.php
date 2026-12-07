<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel relawan.
     */
    public function up(): void
    {
        Schema::create('relawan', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('telepon');
            $table->text('alamat')->nullable();
            $table->string('status')->default('aktif');
            $table->date('tanggal_bergabung');
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel relawan.
     */
    public function down(): void
    {
        Schema::dropIfExists('relawan');
    }
};
