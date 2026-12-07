<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama', 'kategori', 'satuan', 'stok', 'stok_minimum'])]
class Bantuan extends Model
{
    /**
     * Nama tabel (tunggal, bukan bentuk jamak bawaan Laravel).
     */
    protected $table = 'bantuan';

    /**
     * Relasi ke distribusi yang menggunakan bantuan ini.
     */
    public function distribusi(): HasMany
    {
        return $this->hasMany(Distribusi::class);
    }

    /**
     * Cek apakah stok bantuan sudah menipis (stok <= stok minimum).
     */
    public function isStokMenipis(): bool
    {
        return $this->stok <= $this->stok_minimum;
    }
}
