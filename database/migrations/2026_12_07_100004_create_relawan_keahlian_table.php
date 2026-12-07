<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel pivot relawan_keahlian (many-to-many).
     */
    public function up(): void
    {
        Schema::create('relawan_keahlian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('relawan_id')->constrained('relawan')->cascadeOnDelete();
            $table->foreignId('keahlian_id')->constrained('keahlian')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel pivot relawan_keahlian.
     */
    public function down(): void
    {
        Schema::dropIfExists('relawan_keahlian');
    }
};
