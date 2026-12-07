<?php

namespace App\Domain;

/**
 * Bantuan medis (obat-obatan, perlengkapan kesehatan).
 * Kebutuhan: 2 paket obat per orang. Prioritas pengiriman: tinggi.
 */
class MedicalAid extends ReliefResource implements DispatchableInterface
{
    public function getJenis(): string
    {
        return 'medis';
    }

    public function hitungKebutuhan(int $jumlahOrang): int
    {
        return $jumlahOrang * 2;
    }

    public function canDispatch(): bool
    {
        return $this->stok > 0;
    }

    public function getPrioritas(): string
    {
        return 'tinggi';
    }
}
