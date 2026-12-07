<?php

namespace App\Domain;

use Exception;

/**
 * Exception yang dilempar saat stok bantuan tidak mencukupi
 * untuk jumlah yang diminta dalam sebuah distribusi.
 *
 * Pesan error diteruskan dari pemanggil (biasanya berisi nama bantuan,
 * stok yang tersedia, dan jumlah yang diminta) agar mudah dipahami.
 */
class StokTidakCukupException extends Exception
{
    // Constructor memakai bawaan \Exception, pesan diteruskan dari pemanggil.
}
