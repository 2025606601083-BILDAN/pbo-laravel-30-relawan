<?php

namespace App\Domain;

use Illuminate\Support\Facades\Log;

/**
 * Penampung pesan aktivitas sementara, lalu menulisnya ke log Laravel.
 *
 * Materi PBO yang dipakai di sini: Destructor.
 * Method __destruct() dipanggil otomatis saat objek dihancurkan, sehingga
 * semua pesan yang masih tertahan di buffer tetap tertulis ke log —
 * walau proses selesai mendadak atau pemanggil lupa memanggil method
 * penutup secara manual.
 */
class ActivityLogger
{
    /** @var array<int, array{waktu: string, pesan: string}> */
    private array $buffer = [];

    /**
     * Simpan pesan ke buffer beserta waktunya (belum ditulis ke log).
     */
    public function tulis(string $pesan): void
    {
        $this->buffer[] = [
            'waktu' => now()->format('Y-m-d H:i:s'),
            'pesan' => $pesan,
        ];
    }

    /**
     * Destructor: tulis semua isi buffer ke log Laravel saat objek dihancurkan.
     */
    public function __destruct()
    {
        foreach ($this->buffer as $item) {
            Log::info('[aktivitas] ' . $item['waktu'] . ' - ' . $item['pesan']);
        }
    }
}
