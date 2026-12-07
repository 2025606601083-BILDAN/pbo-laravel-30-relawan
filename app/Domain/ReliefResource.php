<?php

namespace App\Domain;

use InvalidArgumentException;

/**
 * Kelas abstrak untuk semua jenis sumber daya bantuan (medis, makanan, logistik).
 *
 * Materi PBO yang dipakai di sini:
 * - Abstraksi: cara menghitung kebutuhan berbeda untuk tiap jenis bantuan,
 *   jadi dihitung lewat method abstrak yang diimplementasikan anak kelasnya.
 * - Enkapsulasi: stok hanya bisa diubah lewat setter/ method yang sudah
 *   divalidasi, tidak bisa diubah sembarangan dari luar.
 */
abstract class ReliefResource
{
    protected string $nama;
    protected string $satuan;
    protected int $stok;
    protected int $stokMinimum = 0;

    public function __construct(string $nama, string $satuan, int $stok, int $stokMinimum = 0)
    {
        $this->nama = $nama;
        $this->satuan = $satuan;
        $this->setStok($stok);
        $this->setStokMinimum($stokMinimum);
    }

    /**
     * Hitung kebutuhan bantuan untuk sejumlah orang.
     * Rumusnya berbeda tiap jenis bantuan (ditentukan anak kelas).
     */
    abstract public function hitungKebutuhan(int $jumlahOrang): int;

    /**
     * Jenis bantuan: 'medis', 'makanan', atau 'logistik'.
     */
    abstract public function getJenis(): string;

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getSatuan(): string
    {
        return $this->satuan;
    }

    public function getStok(): int
    {
        return $this->stok;
    }

    public function getStokMinimum(): int
    {
        return $this->stokMinimum;
    }

    /**
     * Atur stok. Stok tidak boleh negatif.
     */
    public function setStok(int $stok): void
    {
        if ($stok < 0) {
            throw new InvalidArgumentException('Stok tidak boleh negatif.');
        }

        $this->stok = $stok;
    }

    /**
     * Atur batas minimum stok. Nilai tidak boleh negatif.
     */
    public function setStokMinimum(int $nilai): void
    {
        if ($nilai < 0) {
            throw new InvalidArgumentException('Stok minimum tidak boleh negatif.');
        }

        $this->stokMinimum = $nilai;
    }

    /**
     * Apakah stok sudah menyentuh batas minimum dan perlu restock?
     */
    public function butuhRestock(): bool
    {
        return $this->stok <= $this->stokMinimum;
    }

    /**
     * Kurangi stok sebanyak $jumlah.
     *
     * @throws \InvalidArgumentException jika jumlah tidak lebih dari 0.
     * @throws StokTidakCukupException jika jumlah melebihi stok yang tersedia.
     */
    public function kurangiStok(int $jumlah): void
    {
        if ($jumlah <= 0) {
            throw new InvalidArgumentException('Jumlah yang dikurangi harus lebih dari 0.');
        }

        if ($jumlah > $this->stok) {
            throw new StokTidakCukupException(
                "Stok {$this->nama} tidak cukup (tersedia {$this->stok} {$this->satuan}, diminta {$jumlah} {$this->satuan})."
            );
        }

        $this->stok -= $jumlah;
    }
}
