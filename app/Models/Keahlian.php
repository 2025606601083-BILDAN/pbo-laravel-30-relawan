<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['nama', 'deskripsi'])]
class Keahlian extends Model
{
    /**
     * Nama tabel (tunggal, bukan bentuk jamak bawaan Laravel).
     */
    protected $table = 'keahlian';

    /**
     * Relasi many-to-many ke relawan melalui tabel pivot relawan_keahlian.
     */
    public function relawan(): BelongsToMany
    {
        return $this->belongsToMany(Relawan::class, 'relawan_keahlian')->withTimestamps();
    }
}
