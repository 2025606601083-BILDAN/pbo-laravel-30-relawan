<?php

namespace App\Domain;

use Illuminate\Support\Str;

/**
 * Pembangkit kode unik untuk setiap distribusi.
 * Format: DIST-YYYYMMDD-XXXX (XXXX = 4 karakter acak, huruf besar).
 */
final class KodeDistribusi
{
    public static function generate(): string
    {
        return 'DIST-' . date('Ymd') . '-' . strtoupper(Str::random(4));
    }
}
