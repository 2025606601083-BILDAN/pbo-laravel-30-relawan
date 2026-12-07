<?php

namespace App\Domain;

/**
 * Bantuan makanan (beras, mie instan, dan sejenisnya).
 * Kebutuhan: 3 porsi per orang. Prioritas pengiriman: sedang.
 */
class FoodSupply extends ReliefResource implements DispatchableInterface
{
    public function getJenis(): string
    {
        return 'makanan';
    }

    public function hitungKebutuhan(int $jumlahOrang): int
    {
        return $jumlahOrang * 3;
    }

    public function canDispatch(): bool
    {
        return $this->stok > 0;
    }

    public function getPrioritas(): string
    {
        return 'sedang';
    }
}
