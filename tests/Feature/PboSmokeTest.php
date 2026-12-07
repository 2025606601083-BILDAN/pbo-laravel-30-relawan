<?php

namespace Tests\Feature;

use App\Models\Bantuan;
use App\Models\Posko;
use App\Models\Relawan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PboSmokeTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Admin yang sudah login bisa membuka semua halaman utama.
     */
    public function test_halaman_utama_dapat_diakses_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin);

        foreach (['/dashboard', '/posko', '/relawan', '/keahlian', '/bantuan', '/distribusi'] as $url) {
            $this->get($url)->assertStatus(200);
        }
    }

    /**
     * Distribusi mengurangi stok bantuan; jumlah melebihi stok ditolak
     * dan stok tetap utuh.
     */
    public function test_transaksi_distribusi_mengurangi_stok_dan_menolak_stok_kurang(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $posko = Posko::create([
            'nama' => 'Posko Pringsewu',
            'alamat' => 'Jl. Merdeka No. 1',
            'wilayah' => 'Pringsewu',
            'jenis_bencana' => 'Banjir',
            'kapasitas' => 100,
            'status' => 'aktif',
            'penanggung_jawab' => 'Budi',
            'telepon' => '081234567890',
        ]);

        $bantuan = Bantuan::create([
            'nama' => 'Paket Sembako',
            'kategori' => 'makanan',
            'satuan' => 'paket',
            'stok' => 10,
            'stok_minimum' => 2,
        ]);

        $relawan = Relawan::create([
            'nama' => 'Andi Relawan',
            'telepon' => '081298765432',
            'alamat' => 'Jl. Veteran No. 5',
            'status' => 'aktif',
            'tanggal_bergabung' => '2026-12-01',
        ]);

        $this->actingAs($admin);

        // Distribusi 5 dari stok 10 berhasil, stok menjadi 5.
        $this->post('/distribusi', [
            'posko_id' => $posko->id,
            'bantuan_id' => $bantuan->id,
            'relawan_id' => $relawan->id,
            'jumlah' => 5,
            'tanggal_distribusi' => now()->toDateString(),
            'status' => 'terkirim',
            'catatan' => 'Distribusi pertama',
        ])
            ->assertRedirect(route('distribusi.index'))
            ->assertSessionHas('sukses');

        $this->assertSame(5, $bantuan->fresh()->stok);

        // Distribusi 100 dari sisa stok 5 ditolak, stok tetap 5.
        $this->post('/distribusi', [
            'posko_id' => $posko->id,
            'bantuan_id' => $bantuan->id,
            'relawan_id' => $relawan->id,
            'jumlah' => 100,
            'tanggal_distribusi' => now()->toDateString(),
            'status' => 'diproses',
            'catatan' => null,
        ])->assertSessionHasErrors('jumlah');

        $this->assertSame(5, $bantuan->fresh()->stok);
    }
}
