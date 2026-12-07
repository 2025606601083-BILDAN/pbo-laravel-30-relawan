<?php

namespace Database\Seeders;

use App\Models\Keahlian;
use App\Models\Relawan;
use Illuminate\Database\Seeder;

class RelawanSeeder extends Seeder
{
    /**
     * Membuat 9 relawan beserta keahliannya masing-masing.
     */
    public function run(): void
    {
        $data = [
            [
                'nama' => 'Andi Pratama',
                'telepon' => '081212340001',
                'alamat' => 'Jl. Veteran No. 12, Pringsewu',
                'status' => 'aktif',
                'tanggal_bergabung' => '2025-01-15',
                'keahlian' => ['Evakuasi', 'Logistik'],
            ],
            [
                'nama' => 'Siti Rahmawati',
                'telepon' => '081212340002',
                'alamat' => 'Jl. Ahmad Yani No. 45, Pringsewu',
                'status' => 'aktif',
                'tanggal_bergabung' => '2025-03-08',
                'keahlian' => ['Medis', 'Dukungan Psikososial'],
            ],
            [
                'nama' => 'Budi Hartono',
                'telepon' => '081212340003',
                'alamat' => 'Pekon Sidoharjo, Pringsewu',
                'status' => 'aktif',
                'tanggal_bergabung' => '2025-05-20',
                'keahlian' => ['Logistik', 'Dapur Umum'],
            ],
            [
                'nama' => 'Maya Kusuma',
                'telepon' => '081212340004',
                'alamat' => 'Jl. Merdeka No. 8, Pringsewu',
                'status' => 'aktif',
                'tanggal_bergabung' => '2025-07-11',
                'keahlian' => ['Medis', 'Komunikasi'],
            ],
            [
                'nama' => 'Rizky Ramadhan',
                'telepon' => '081212340005',
                'alamat' => 'Pekon Fajaresuk, Pringsewu',
                'status' => 'aktif',
                'tanggal_bergabung' => '2025-09-02',
                'keahlian' => ['Evakuasi', 'Komunikasi', 'Logistik'],
            ],
            [
                'nama' => 'Dewi Anggraini',
                'telepon' => '081212340006',
                'alamat' => 'Jl. KH. Ahmad Dahlan No. 30, Pringsewu',
                'status' => 'aktif',
                'tanggal_bergabung' => '2026-01-10',
                'keahlian' => ['Dapur Umum', 'Dukungan Psikososial'],
            ],
            [
                'nama' => 'Joko Susilo',
                'telepon' => '081212340007',
                'alamat' => 'Pekon Sukoharjo, Pringsewu',
                'status' => 'aktif',
                'tanggal_bergabung' => '2026-02-18',
                'keahlian' => ['Evakuasi'],
            ],
            [
                'nama' => 'Rina Marlina',
                'telepon' => '081212340008',
                'alamat' => 'Jl. Raya Gadingrejo No. 5, Pringsewu',
                'status' => 'nonaktif',
                'tanggal_bergabung' => '2025-04-25',
                'keahlian' => ['Medis'],
            ],
            [
                'nama' => 'Fajar Nugroho',
                'telepon' => '081212340009',
                'alamat' => 'Pekon Ambarawa, Pringsewu',
                'status' => 'nonaktif',
                'tanggal_bergabung' => '2025-11-30',
                'keahlian' => ['Logistik', 'Komunikasi'],
            ],
        ];

        foreach ($data as $item) {
            $namaKeahlian = $item['keahlian'];
            unset($item['keahlian']);

            $relawan = Relawan::create($item);

            // Cari id keahlian berdasarkan nama, lalu lampirkan ke relawan.
            $keahlianIds = Keahlian::whereIn('nama', $namaKeahlian)->pluck('id');
            $relawan->keahlian()->attach($keahlianIds);
        }
    }
}
