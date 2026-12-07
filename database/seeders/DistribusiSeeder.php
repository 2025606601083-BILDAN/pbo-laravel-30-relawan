<?php

namespace Database\Seeders;

use App\Models\Bantuan;
use App\Models\Distribusi;
use App\Models\Posko;
use App\Models\Relawan;
use Illuminate\Database\Seeder;

class DistribusiSeeder extends Seeder
{
    /**
     * Membuat 6 distribusi bantuan dan mengurangi stok bantuan terkait.
     */
    public function run(): void
    {
        $data = [
            [
                'kode' => 'DIST-2026-001',
                'posko' => 'Posko Banjir Pekon Sidoharjo',
                'bantuan' => 'Beras',
                'relawan' => 'Andi Pratama',
                'jumlah' => 100,
                'tanggal_distribusi' => '2026-12-01',
                'status' => 'selesai',
                'catatan' => 'Distribusi beras untuk 50 kepala keluarga terdampak banjir.',
            ],
            [
                'kode' => 'DIST-2026-002',
                'posko' => 'Posko Banjir Pekon Sidoharjo',
                'bantuan' => 'Air Mineral',
                'relawan' => 'Budi Hartono',
                'jumlah' => 50,
                'tanggal_distribusi' => '2026-12-02',
                'status' => 'selesai',
                'catatan' => 'Air mineral untuk kebutuhan minum pengungsi selama tiga hari.',
            ],
            [
                'kode' => 'DIST-2026-003',
                'posko' => 'Posko Gempa Kecamatan Gadingrejo',
                'bantuan' => 'Tenda',
                'relawan' => 'Rizky Ramadhan',
                'jumlah' => 10,
                'tanggal_distribusi' => '2026-12-03',
                'status' => 'terkirim',
                'catatan' => 'Tenda darurat untuk keluarga yang rumahnya rusak akibat gempa.',
            ],
            [
                'kode' => 'DIST-2026-004',
                'posko' => 'Posko Gempa Kecamatan Gadingrejo',
                'bantuan' => 'Obat-obatan',
                'relawan' => 'Siti Rahmawati',
                'jumlah' => 20,
                'tanggal_distribusi' => '2026-12-04',
                'status' => 'terkirim',
                'catatan' => 'Paket obat-obatan untuk posko kesehatan di Gadingrejo.',
            ],
            [
                'kode' => 'DIST-2026-005',
                'posko' => 'Posko Banjir Kelurahan Pringsewu Barat',
                'bantuan' => 'Mie Instan',
                'relawan' => 'Maya Kusuma',
                'jumlah' => 40,
                'tanggal_distribusi' => '2026-12-05',
                'status' => 'terkirim',
                'catatan' => 'Mie instan untuk dapur umum posko Pringsewu Barat.',
            ],
            [
                'kode' => 'DIST-2026-006',
                'posko' => 'Posko Banjir Kelurahan Pringsewu Barat',
                'bantuan' => 'Selimut',
                'relawan' => 'Joko Susilo',
                'jumlah' => 60,
                'tanggal_distribusi' => '2026-12-06',
                'status' => 'terkirim',
                'catatan' => 'Selimut untuk pengungsi anak-anak dan lansia.',
            ],
        ];

        foreach ($data as $item) {
            // Cari posko, bantuan, dan relawan berdasarkan nama (tanpa hardcode id).
            $posko = Posko::where('nama', $item['posko'])->firstOrFail();
            $bantuan = Bantuan::where('nama', $item['bantuan'])->firstOrFail();
            $relawan = Relawan::where('nama', $item['relawan'])->firstOrFail();

            Distribusi::create([
                'kode' => $item['kode'],
                'posko_id' => $posko->id,
                'bantuan_id' => $bantuan->id,
                'relawan_id' => $relawan->id,
                'jumlah' => $item['jumlah'],
                'tanggal_distribusi' => $item['tanggal_distribusi'],
                'status' => $item['status'],
                'catatan' => $item['catatan'],
            ]);

            // Kurangi stok bantuan sesuai jumlah yang didistribusikan.
            $bantuan->decrement('stok', $item['jumlah']);
        }
    }
}
