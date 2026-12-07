<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama', 'alamat', 'wilayah', 'jenis_bencana', 'kapasitas', 'status', 'penanggung_jawab', 'telepon'])]
class Posko extends Model
{
    /**
     * Nama tabel (tunggal, bukan bentuk jamak bawaan Laravel).
     */
    protected $table = 'posko';

    /**
     * Relasi ke distribusi yang ditujukan ke posko ini.
     */
    public function distribusi(): HasMany
    {
        return $this->hasMany(Distribusi::class);
    }

    /**
     * Scope untuk mengambil hanya posko yang berstatus aktif.
     */
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
}
