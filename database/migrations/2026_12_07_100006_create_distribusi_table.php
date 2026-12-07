<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel distribusi.
     */
    public function up(): void
    {
        Schema::create('distribusi', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->foreignId('posko_id')->constrained('posko')->restrictOnDelete();
            $table->foreignId('bantuan_id')->constrained('bantuan')->restrictOnDelete();
            $table->foreignId('relawan_id')->constrained('relawan')->restrictOnDelete();
            $table->integer('jumlah');
            $table->date('tanggal_distribusi');
            $table->string('status')->default('terkirim');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel distribusi.
     */
    public function down(): void
    {
        Schema::dropIfExists('distribusi');
    }
};
