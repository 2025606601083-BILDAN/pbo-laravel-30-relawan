<?php

namespace Database\Seeders;

use App\Models\Posko;
use Illuminate\Database\Seeder;

class PoskoSeeder extends Seeder
{
    /**
     * Membuat 4 posko bencana di wilayah Pringsewu dan sekitarnya.
     */
    public function run(): void
    {
        Posko::create([
            'nama' => 'Posko Banjir Pekon Sidoharjo',
            'alamat' => 'Balai Pekon Sidoharjo',
            'wilayah' => 'Pringsewu',
            'jenis_bencana' => 'Banjir',
            'kapasitas' => 200,
            'status' => 'aktif',
            'penanggung_jawab' => 'Slamet Riyadi',
            'telepon' => '081234567890',
        ]);

        Posko::create([
            'nama' => 'Posko Gempa Kecamatan Gadingrejo',
            'alamat' => 'Balai Kecamatan Gadingrejo',
            'wilayah' => 'Gadingrejo',
            'jenis_bencana' => 'Gempa Bumi',
            'kapasitas' => 150,
            'status' => 'aktif',
            'penanggung_jawab' => 'Dewi Lestari',
            'telepon' => '081234567891',
        ]);

        Posko::create([
            'nama' => 'Posko Banjir Kelurahan Pringsewu Barat',
            'alamat' => 'Balai Kelurahan Pringsewu Barat',
            'wilayah' => 'Pringsewu',
            'jenis_bencana' => 'Banjir',
            'kapasitas' => 120,
            'status' => 'aktif',
            'penanggung_jawab' => 'Budi Santoso',
            'telepon' => '081234567892',
        ]);

        Posko::create([
            'nama' => 'Posko Longsor Kecamatan Ambarawa',
            'alamat' => 'Balai Kecamatan Ambarawa',
            'wilayah' => 'Ambarawa',
            'jenis_bencana' => 'Tanah Longsor',
            'kapasitas' => 80,
            'status' => 'nonaktif',
            'penanggung_jawab' => 'Agus Wijaya',
            'telepon' => '081234567893',
        ]);
    }
}
