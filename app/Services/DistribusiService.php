<?php

namespace App\Services;

use App\Domain\ActivityLogger;
use App\Domain\KodeDistribusi;
use App\Domain\ResourceResolver;
use App\Domain\StokTidakCukupException;
use App\Models\Bantuan;
use App\Models\Distribusi;
use Illuminate\Support\Facades\DB;

/**
 * Logika bisnis pembuatan dan pengubahan distribusi bantuan.
 *
 * Aturan utama: stok bantuan harus dicek dan dikurangi di dalam
 * satu transaksi database, supaya tidak ada distribusi yang tercatat
 * tanpa pengurangan stok (atau sebaliknya).
 */
class DistribusiService
{
    /**
     * Buat distribusi baru dan kurangi stok bantuan terkait.
     *
     * @param  array{posko_id: int, bantuan_id: int, relawan_id: int, jumlah: int, tanggal_distribusi: string, status: string, catatan?: string}  $data
     *
     * @throws StokTidakCukupException jika stok bantuan tidak mencukupi.
     */
    public function buatDistribusi(array $data): Distribusi
    {
        return DB::transaction(function () use ($data) {
            // Kunci baris bantuan agar tidak ada dua distribusi yang
            // mengambil stok yang sama dalam waktu bersamaan.
            $bantuan = Bantuan::lockForUpdate()->findOrFail($data['bantuan_id']);

            $resource = ResourceResolver::dariBantuan($bantuan);

            if (! $resource->canDispatch() || $resource->getStok() < $data['jumlah']) {
                throw new StokTidakCukupException(
                    "Stok {$bantuan->nama} tidak cukup (tersedia {$bantuan->stok}, diminta {$data['jumlah']})."
                );
            }

            $resource->kurangiStok((int) $data['jumlah']);
            $bantuan->stok = $resource->getStok();
            $bantuan->save();

            $logger = new ActivityLogger();
            $logger->tulis("Distribusi {$data['jumlah']} {$bantuan->satuan} {$bantuan->nama} ke posko {$data['posko_id']}");

            $distribusi = Distribusi::create([...$data, 'kode' => KodeDistribusi::generate()]);

            return $distribusi;
        });
    }

    /**
     * Ubah distribusi yang sudah ada.
     *
     * Bantuan TIDAK boleh diubah saat edit ($data tidak berisi bantuan_id).
     * Stok lama dikembalikan dulu, lalu stok baru divalidasi dan dikurangi.
     * Jika stok baru tidak cukup, transaksi otomatis rollback sehingga
     * stok lama tetap utuh.
     *
     * @param  array{jumlah?: int, posko_id?: int, relawan_id?: int, tanggal_distribusi?: string, status?: string, catatan?: string}  $data
     *
     * @throws StokTidakCukupException jika stok bantuan tidak mencukupi jumlah baru.
     */
    public function ubahDistribusi(Distribusi $distribusi, array $data): Distribusi
    {
        return DB::transaction(function () use ($distribusi, $data) {
            $bantuan = Bantuan::lockForUpdate()->findOrFail($distribusi->bantuan_id);

            // Kembalikan stok lama ke gudang sebelum menghitung ulang.
            $bantuan->stok += $distribusi->jumlah;
            $bantuan->save();

            $resource = ResourceResolver::dariBantuan($bantuan);

            if ($resource->getStok() < $data['jumlah']) {
                throw new StokTidakCukupException(
                    "Stok {$bantuan->nama} tidak cukup (tersedia {$bantuan->stok}, diminta {$data['jumlah']})."
                );
            }

            $resource->kurangiStok((int) $data['jumlah']);
            $bantuan->stok = $resource->getStok();
            $bantuan->save();

            $distribusi->update($data);

            return $distribusi->fresh();
        });
    }
}
