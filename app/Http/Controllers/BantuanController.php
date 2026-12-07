<?php

namespace App\Http\Controllers;

use App\Domain\LogsActivity;
use App\Models\Bantuan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class BantuanController extends Controller
{
    use LogsActivity;

    /**
     * Tampilkan daftar bantuan dengan pencarian.
     */
    public function index(Request $request)
    {
        $bantuan = Bantuan::query()
            ->when($request->q, function ($query, $q) {
                $query->where('nama', 'like', "%{$q}%")
                    ->orWhere('kategori', 'like', "%{$q}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('bantuan.index', compact('bantuan'));
    }

    /**
     * Tampilkan formulir tambah bantuan.
     */
    public function create()
    {
        return view('bantuan.create');
    }

    /**
     * Simpan bantuan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->aturan());

        $bantuan = Bantuan::create($validated);

        $this->catatAktivitas('Tambah Bantuan', 'Bantuan '.$bantuan->nama.' ditambahkan.');

        return redirect()->route('bantuan.index')
            ->with('sukses', 'Bantuan berhasil ditambahkan.');
    }

    /**
     * Tampilkan formulir ubah bantuan.
     */
    public function edit(Bantuan $bantuan)
    {
        return view('bantuan.edit', compact('bantuan'));
    }

    /**
     * Perbarui data bantuan.
     */
    public function update(Request $request, Bantuan $bantuan)
    {
        $validated = $request->validate($this->aturan());

        $bantuan->update($validated);

        $this->catatAktivitas('Ubah Bantuan', 'Bantuan '.$bantuan->nama.' diperbarui.');

        return redirect()->route('bantuan.index')
            ->with('sukses', 'Bantuan berhasil diperbarui.');
    }

    /**
     * Hapus bantuan. Hanya admin yang boleh menghapus.
     */
    public function destroy(Bantuan $bantuan)
    {
        if (! auth()->user()->isAdmin()) {
            abort(403, 'Hanya admin yang boleh menghapus data.');
        }

        try {
            $bantuan->delete();

            $this->catatAktivitas('Hapus Bantuan', 'Bantuan '.$bantuan->nama.' dihapus.');
        } catch (QueryException $e) {
            return back()->with('error', 'Bantuan tidak dapat dihapus karena masih dipakai pada data distribusi.');
        }

        return redirect()->route('bantuan.index')
            ->with('sukses', 'Bantuan berhasil dihapus.');
    }

    /**
     * Aturan validasi untuk tambah dan ubah bantuan.
     */
    protected function aturan(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'in:medis,makanan,logistik'],
            'satuan' => ['required', 'string', 'max:20'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
        ];
    }
}
