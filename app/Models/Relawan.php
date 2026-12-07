<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama', 'telepon', 'alamat', 'status', 'tanggal_bergabung'])]
class Relawan extends Model
{
    /**
     * Nama tabel (tunggal, bukan bentuk jamak bawaan Laravel).
     */
    protected $table = 'relawan';

    /**
     * Relasi many-to-many ke keahlian melalui tabel pivot relawan_keahlian.
     */
    public function keahlian(): BelongsToMany
    {
        return $this->belongsToMany(Keahlian::class, 'relawan_keahlian')->withTimestamps();
    }

    /**
     * Relasi ke distribusi yang dilakukan relawan ini.
     */
    public function distribusi(): HasMany
    {
        return $this->hasMany(Distribusi::class);
    }
}
