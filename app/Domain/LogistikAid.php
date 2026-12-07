<?php

namespace App\Domain;

/**
 * Bantuan logistik (selimut, tenda, pakaian, dan sejenisnya).
 * Kebutuhan: 1 paket per orang. Prioritas pengiriman: rendah.
 */
class LogistikAid extends ReliefResource implements DispatchableInterface
{
    public function getJenis(): string
    {
        return 'logistik';
    }

    public function hitungKebutuhan(int $jumlahOrang): int
    {
        return $jumlahOrang * 1;
    }

    public function canDispatch(): bool
    {
        return $this->stok > 0;
    }

    public function getPrioritas(): string
    {
        return 'rendah';
    }
}
