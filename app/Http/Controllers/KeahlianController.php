<?php

namespace App\Http\Controllers;

use App\Domain\LogsActivity;
use App\Models\Keahlian;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class KeahlianController extends Controller
{
    use LogsActivity;

    /**
     * Tampilkan daftar keahlian dengan pencarian.
     */
    public function index(Request $request)
    {
        $keahlian = Keahlian::query()
            ->when($request->q, function ($query, $q) {
                $query->where('nama', 'like', "%{$q}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('keahlian.index', compact('keahlian'));
    }

    /**
     * Tampilkan formulir tambah keahlian.
     */
    public function create()
    {
        return view('keahlian.create');
    }

    /**
     * Simpan keahlian baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->aturan());

        $keahlian = Keahlian::create($validated);

        $this->catatAktivitas('Tambah Keahlian', 'Keahlian '.$keahlian->nama.' ditambahkan.');

        return redirect()->route('keahlian.index')
            ->with('sukses', 'Keahlian berhasil ditambahkan.');
    }

    /**
     * Tampilkan formulir ubah keahlian.
     */
    public function edit(Keahlian $keahlian)
    {
        return view('keahlian.edit', compact('keahlian'));
    }

    /**
     * Perbarui data keahlian.
     */
    public function update(Request $request, Keahlian $keahlian)
    {
        $validated = $request->validate($this->aturan());

        $keahlian->update($validated);

        $this->catatAktivitas('Ubah Keahlian', 'Keahlian '.$keahlian->nama.' diperbarui.');

        return redirect()->route('keahlian.index')
            ->with('sukses', 'Keahlian berhasil diperbarui.');
    }

    /**
     * Hapus keahlian. Hanya admin yang boleh menghapus.
     */
    public function destroy(Keahlian $keahlian)
    {
        if (! auth()->user()->isAdmin()) {
            abort(403, 'Hanya admin yang boleh menghapus data.');
        }

        try {
            $keahlian->delete();

            $this->catatAktivitas('Hapus Keahlian', 'Keahlian '.$keahlian->nama.' dihapus.');
        } catch (QueryException $e) {
            return back()->with('error', 'Keahlian tidak dapat dihapus karena masih dipakai oleh relawan.');
        }

        return redirect()->route('keahlian.index')
            ->with('sukses', 'Keahlian berhasil dihapus.');
    }

    /**
     * Aturan validasi untuk tambah dan ubah keahlian.
     */
    protected function aturan(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
        ];
    }
}
