<?php

namespace App\Domain;

/**
 * Kontrak untuk sumber daya bantuan yang bisa dikirim (dispatch) ke posko.
 *
 * Setiap jenis bantuan (medis, makanan, logistik) wajib menyatakan
 * apakah stoknya masih bisa dikirim dan seberapa tinggi prioritasnya.
 */
interface DispatchableInterface
{
    /**
     * Apakah bantuan ini masih bisa dikirim (stok tersedia)?
     */
    public function canDispatch(): bool;

    /**
     * Tingkat prioritas pengiriman: 'tinggi', 'sedang', atau 'rendah'.
     */
    public function getPrioritas(): string;
}
