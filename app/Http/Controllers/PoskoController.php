<?php

namespace App\Http\Controllers;

use App\Domain\LogsActivity;
use App\Models\Posko;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class PoskoController extends Controller
{
    use LogsActivity;

    /**
     * Tampilkan daftar posko dengan pencarian.
     */
    public function index(Request $request)
    {
        $posko = Posko::query()
            ->when($request->q, function ($query, $q) {
                $query->where('nama', 'like', "%{$q}%")
                    ->orWhere('wilayah', 'like', "%{$q}%")
                    ->orWhere('jenis_bencana', 'like', "%{$q}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('posko.index', compact('posko'));
    }

    /**
     * Tampilkan formulir tambah posko.
     */
    public function create()
    {
        return view('posko.create');
    }

    /**
     * Simpan posko baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->aturan());

        $posko = Posko::create($validated);

        $this->catatAktivitas('Tambah Posko', 'Posko '.$posko->nama.' ditambahkan.');

        return redirect()->route('posko.index')
            ->with('sukses', 'Posko berhasil ditambahkan.');
    }

    /**
     * Tampilkan formulir ubah posko.
     */
    public function edit(Posko $posko)
    {
        return view('posko.edit', compact('posko'));
    }

    /**
     * Perbarui data posko.
     */
    public function update(Request $request, Posko $posko)
    {
        $validated = $request->validate($this->aturan());

        $posko->update($validated);

        $this->catatAktivitas('Ubah Posko', 'Posko '.$posko->nama.' diperbarui.');

        return redirect()->route('posko.index')
            ->with('sukses', 'Posko berhasil diperbarui.');
    }

    /**
     * Hapus posko. Hanya admin yang boleh menghapus.
     */
    public function destroy(Posko $posko)
    {
        if (! auth()->user()->isAdmin()) {
            abort(403, 'Hanya admin yang boleh menghapus data.');
        }

        try {
            $posko->delete();

            $this->catatAktivitas('Hapus Posko', 'Posko '.$posko->nama.' dihapus.');
        } catch (QueryException $e) {
            return back()->with('error', 'Posko tidak dapat dihapus karena masih dipakai pada data distribusi.');
        }

        return redirect()->route('posko.index')
            ->with('sukses', 'Posko berhasil dihapus.');
    }

    /**
     * Aturan validasi untuk tambah dan ubah posko.
     */
    protected function aturan(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'wilayah' => ['required', 'string', 'max:100'],
            'jenis_bencana' => ['required', 'string', 'max:100'],
            'kapasitas' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'penanggung_jawab' => ['required', 'string', 'max:255'],
            'telepon' => ['required', 'string', 'max:20'],
        ];
    }
}
