<?php

namespace App\Http\Controllers;

use App\Domain\LogsActivity;
use App\Models\Keahlian;
use App\Models\Relawan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class RelawanController extends Controller
{
    use LogsActivity;

    /**
     * Tampilkan daftar relawan dengan pencarian.
     */
    public function index(Request $request)
    {
        $relawan = Relawan::with('keahlian')
            ->when($request->q, function ($query, $q) {
                $query->where('nama', 'like', "%{$q}%")
                    ->orWhere('telepon', 'like', "%{$q}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('relawan.index', compact('relawan'));
    }

    /**
     * Tampilkan formulir tambah relawan.
     */
    public function create()
    {
        $semuaKeahlian = Keahlian::orderBy('nama')->get();

        return view('relawan.create', compact('semuaKeahlian'));
    }

    /**
     * Simpan relawan baru beserta keahliannya.
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->aturan());

        $relawan = Relawan::create($validated);
        $relawan->keahlian()->sync($request->input('keahlian', []));

        $this->catatAktivitas('Tambah Relawan', 'Relawan '.$relawan->nama.' ditambahkan.');

        return redirect()->route('relawan.index')
            ->with('sukses', 'Relawan berhasil ditambahkan.');
    }

    /**
     * Tampilkan formulir ubah relawan.
     */
    public function edit(Relawan $relawan)
    {
        $semuaKeahlian = Keahlian::orderBy('nama')->get();

        return view('relawan.edit', compact('relawan', 'semuaKeahlian'));
    }

    /**
     * Perbarui data relawan beserta keahliannya.
     */
    public function update(Request $request, Relawan $relawan)
    {
        $validated = $request->validate($this->aturan());

        $relawan->update($validated);
        $relawan->keahlian()->sync($request->input('keahlian', []));

        $this->catatAktivitas('Ubah Relawan', 'Relawan '.$relawan->nama.' diperbarui.');

        return redirect()->route('relawan.index')
            ->with('sukses', 'Relawan berhasil diperbarui.');
    }

    /**
     * Hapus relawan. Hanya admin yang boleh menghapus.
     */
    public function destroy(Relawan $relawan)
    {
        if (! auth()->user()->isAdmin()) {
            abort(403, 'Hanya admin yang boleh menghapus data.');
        }

        try {
            $relawan->delete();

            $this->catatAktivitas('Hapus Relawan', 'Relawan '.$relawan->nama.' dihapus.');
        } catch (QueryException $e) {
            return back()->with('error', 'Relawan tidak dapat dihapus karena masih dipakai pada data distribusi.');
        }

        return redirect()->route('relawan.index')
            ->with('sukses', 'Relawan berhasil dihapus.');
    }

    /**
     * Aturan validasi untuk tambah dan ubah relawan.
     */
    protected function aturan(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'telepon' => ['required', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'tanggal_bergabung' => ['required', 'date'],
            'keahlian' => ['nullable', 'array'],
            'keahlian.*' => ['exists:keahlian,id'],
        ];
    }
}
