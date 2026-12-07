<?php

namespace App\Domain;

use Illuminate\Support\Facades\Log;

/**
 * Trait untuk mencatat aktivitas (dipakai controller).
 * Contoh: $this->catatAktivitas('distribusi dibuat', 'Kode DIST-20261207-ABCD');
 */
trait LogsActivity
{
    public function catatAktivitas(string $aksi, string $detail = ''): void
    {
        Log::info("[{$aksi}] {$detail}");
    }
}
