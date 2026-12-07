<?php

namespace App\Http\Controllers;

use App\Domain\Statistik;
use App\Models\Distribusi;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard dengan angka ringkasan dan distribusi terbaru.
     */
    public function index()
    {
        $distribusiTerbaru = Distribusi::with(['posko', 'bantuan', 'relawan'])
            ->orderBy('tanggal_distribusi', 'desc')
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        return view('dashboard.index', [
            'totalRelawan' => Statistik::totalRelawan(),
            'totalPoskoAktif' => Statistik::totalPoskoAktif(),
            'totalStokBantuan' => Statistik::totalStokBantuan(),
            'totalDistribusi' => Statistik::totalDistribusi(),
            'distribusiPerWilayah' => Statistik::distribusiPerWilayah(),
            'distribusiTerbaru' => $distribusiTerbaru,
        ]);
    }
}
