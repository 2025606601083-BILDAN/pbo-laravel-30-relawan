<?php

namespace App\Domain;

use App\Models\Bantuan;
use InvalidArgumentException;

/**
 * Mengubah model Bantuan dari database menjadi objek domain
 * (MedicalAid / FoodSupply / LogistikAid) sesuai kategorinya.
 */
class ResourceResolver
{
    /**
     * Buat objek domain dari satu record bantuan.
     *
     * @throws InvalidArgumentException jika kategori bantuan tidak dikenal.
     */
    public static function dariBantuan(Bantuan $bantuan): ReliefResource
    {
        return match ($bantuan->kategori) {
            'medis' => new MedicalAid($bantuan->nama, $bantuan->satuan, $bantuan->stok, $bantuan->stok_minimum),
            'makanan' => new FoodSupply($bantuan->nama, $bantuan->satuan, $bantuan->stok, $bantuan->stok_minimum),
            'logistik' => new LogistikAid($bantuan->nama, $bantuan->satuan, $bantuan->stok, $bantuan->stok_minimum),
            default => throw new InvalidArgumentException(
                'Kategori bantuan tidak dikenal: ' . $bantuan->kategori
            ),
        };
    }

    /**
     * Hitung kebutuhan bantuan untuk sejumlah orang, berdasarkan kategorinya.
     */
    public static function kebutuhanUntuk(Bantuan $bantuan, int $jumlahOrang): int
    {
        return static::dariBantuan($bantuan)->hitungKebutuhan($jumlahOrang);
    }
}
