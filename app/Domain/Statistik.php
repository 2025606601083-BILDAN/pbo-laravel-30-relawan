<?php

namespace App\Domain;

use App\Models\Bantuan;
use App\Models\Distribusi;
use App\Models\Posko;
use App\Models\Relawan;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Kumpulan angka ringkasan untuk dashboard:
 * total relawan, posko aktif, stok bantuan, distribusi,
 * dan distribusi per wilayah.
 */
class Statistik
{
    /**
     * Jumlah seluruh relawan yang terdaftar.
     */
    public static function totalRelawan(): int
    {
        return Relawan::count();
    }

    /**
     * Jumlah posko yang berstatus aktif.
     */
    public static function totalPoskoAktif(): int
    {
        return Posko::where('status', 'aktif')->count();
    }

    /**
     * Jumlah seluruh stok bantuan yang tersedia.
     */
    public static function totalStokBantuan(): int
    {
        return (int) Bantuan::sum('stok');
    }

    /**
     * Jumlah seluruh kejadian distribusi.
     */
    public static function totalDistribusi(): int
    {
        return Distribusi::count();
    }

    /**
     * Rekap distribusi per wilayah posko.
     *
     * Setiap baris berisi: wilayah, total (jumlah bantuan yang
     * didistribusikan), dan jumlah_kejadian (banyaknya distribusi).
     */
    public static function distribusiPerWilayah(): Collection
    {
        return Distribusi::query()
            ->join('posko', 'distribusi.posko_id', '=', 'posko.id')
            ->select(
                'posko.wilayah',
                DB::raw('SUM(distribusi.jumlah) as total'),
                DB::raw('COUNT(distribusi.id) as jumlah_kejadian')
            )
            ->groupBy('posko.wilayah')
            ->get();
    }
}
