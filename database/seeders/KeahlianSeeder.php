<?php

namespace Database\Seeders;

use App\Models\Keahlian;
use Illuminate\Database\Seeder;

class KeahlianSeeder extends Seeder
{
    /**
     * Membuat 6 keahlian relawan.
     */
    public function run(): void
    {
        $keahlian = [
            ['nama' => 'Medis', 'deskripsi' => 'Pertolongan pertama dan perawatan korban'],
            ['nama' => 'Logistik', 'deskripsi' => 'Pengelolaan dan distribusi bantuan'],
            ['nama' => 'Evakuasi', 'deskripsi' => 'Evakuasi korban dari lokasi bencana'],
            ['nama' => 'Dapur Umum', 'deskripsi' => 'Memasak dan penyediaan makanan'],
            ['nama' => 'Komunikasi', 'deskripsi' => 'Koordinasi dan penyebaran informasi'],
            ['nama' => 'Dukungan Psikososial', 'deskripsi' => 'Pendampingan psikologis bagi korban'],
        ];

        foreach ($keahlian as $item) {
            Keahlian::create($item);
        }
    }
}
