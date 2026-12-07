<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['kode', 'posko_id', 'bantuan_id', 'relawan_id', 'jumlah', 'tanggal_distribusi', 'status', 'catatan'])]
class Distribusi extends Model
{
    /**
     * Nama tabel (tunggal, bukan bentuk jamak bawaan Laravel).
     */
    protected $table = 'distribusi';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_distribusi' => 'date',
        ];
    }

    /**
     * Relasi ke posko tujuan distribusi.
     */
    public function posko(): BelongsTo
    {
        return $this->belongsTo(Posko::class);
    }

    /**
     * Relasi ke bantuan yang didistribusikan.
     */
    public function bantuan(): BelongsTo
    {
        return $this->belongsTo(Bantuan::class);
    }

    /**
     * Relasi ke relawan yang melakukan distribusi.
     */
    public function relawan(): BelongsTo
    {
        return $this->belongsTo(Relawan::class);
    }
}
