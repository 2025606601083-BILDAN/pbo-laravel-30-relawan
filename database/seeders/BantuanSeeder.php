<?php

namespace Database\Seeders;

use App\Models\Bantuan;
use Illuminate\Database\Seeder;

class BantuanSeeder extends Seeder
{
    /**
     * Membuat 8 jenis bantuan beserta stoknya.
     */
    public function run(): void
    {
        $bantuan = [
            ['nama' => 'Beras', 'kategori' => 'makanan', 'satuan' => 'kg', 'stok' => 500, 'stok_minimum' => 50],
            ['nama' => 'Mie Instan', 'kategori' => 'makanan', 'satuan' => 'dus', 'stok' => 120, 'stok_minimum' => 10],
            ['nama' => 'Air Mineral', 'kategori' => 'makanan', 'satuan' => 'dus', 'stok' => 200, 'stok_minimum' => 20],
            ['nama' => 'Obat-obatan', 'kategori' => 'medis', 'satuan' => 'paket', 'stok' => 80, 'stok_minimum' => 10],
            ['nama' => 'Selimut', 'kategori' => 'logistik', 'satuan' => 'buah', 'stok' => 150, 'stok_minimum' => 15],
            ['nama' => 'Tenda', 'kategori' => 'logistik', 'satuan' => 'unit', 'stok' => 25, 'stok_minimum' => 5],
            ['nama' => 'Masker', 'kategori' => 'medis', 'satuan' => 'kotak', 'stok' => 100, 'stok_minimum' => 10],
            ['nama' => 'Pakaian Layak Pakai', 'kategori' => 'logistik', 'satuan' => 'paket', 'stok' => 60, 'stok_minimum' => 5],
        ];

        foreach ($bantuan as $item) {
            Bantuan::create($item);
        }
    }
}
