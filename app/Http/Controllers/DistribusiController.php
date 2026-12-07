<?php

namespace App\Http\Controllers;

use App\Domain\LogsActivity;
use App\Domain\StokTidakCukupException;
use App\Models\Bantuan;
use App\Models\Distribusi;
use App\Models\Posko;
use App\Models\Relawan;
use App\Services\DistribusiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DistribusiController extends Controller
{
    use LogsActivity;

    public function __construct(protected DistribusiService $service)
    {
    }

    /**
     * Tampilkan daftar distribusi dengan pencarian berdasarkan kode.
     */
    public function index(Request $request)
    {
        $distribusi = Distribusi::with(['posko', 'bantuan', 'relawan'])
            ->when($request->q, function ($query, $q) {
                $query->where('kode', 'like', "%{$q}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('distribusi.index', compact('distribusi'));
    }

    /**
     * Tampilkan formulir tambah distribusi.
     */
    public function create()
    {
        $posko = Posko::aktif()->orderBy('nama')->get();
        $bantuan = Bantuan::orderBy('nama')->get();
        $relawan = Relawan::where('status', 'aktif')->orderBy('nama')->get();

        return view('distribusi.create', compact('posko', 'bantuan', 'relawan'));
    }

    /**
     * Simpan distribusi baru melalui DistribusiService
     * (stok bantuan dicek dan dikurangi otomatis di dalam transaksi).
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->aturan());

        try {
            $distribusi = $this->service->buatDistribusi($validated);
        } catch (StokTidakCukupException $e) {
            return back()->withInput()->withErrors(['jumlah' => $e->getMessage()]);
        }

        $this->catatAktivitas('Buat Distribusi', 'Distribusi '.$distribusi->kode.' dibuat.');

        return redirect()->route('distribusi.index')
            ->with('sukses', 'Distribusi '.$distribusi->kode.' berhasil dibuat.');
    }

    /**
     * Tampilkan detail satu distribusi.
     */
    public function show(Distribusi $distribusi)
    {
        $distribusi->load(['posko', 'bantuan', 'relawan']);

        return view('distribusi.show', compact('distribusi'));
    }

    /**
     * Tampilkan formulir ubah distribusi.
     * Bantuan tidak bisa diubah, jadi daftar bantuan tidak dikirim ke view.
     */
    public function edit(Distribusi $distribusi)
    {
        $posko = Posko::orderBy('nama')->get();
        $relawan = Relawan::orderBy('nama')->get();

        return view('distribusi.edit', compact('distribusi', 'posko', 'relawan'));
    }

    /**
     * Perbarui distribusi melalui DistribusiService
     * (stok lama dikembalikan, stok baru dicek dan dikurangi otomatis).
     */
    public function update(Request $request, Distribusi $distribusi)
    {
        $validated = $request->validate($this->aturan(false));

        try {
            $distribusi = $this->service->ubahDistribusi($distribusi, $validated);
        } catch (StokTidakCukupException $e) {
            return back()->withInput()->withErrors(['jumlah' => $e->getMessage()]);
        }

        $this->catatAktivitas('Ubah Distribusi', 'Distribusi '.$distribusi->kode.' diperbarui.');

        return redirect()->route('distribusi.index')
            ->with('sukses', 'Distribusi '.$distribusi->kode.' berhasil diperbarui.');
    }

    /**
     * Hapus distribusi dan kembalikan stok bantuan. Hanya admin yang boleh menghapus.
     */
    public function destroy(Distribusi $distribusi)
    {
        if (! auth()->user()->isAdmin()) {
            abort(403, 'Hanya admin yang boleh menghapus data.');
        }

        DB::transaction(function () use ($distribusi) {
            $distribusi->bantuan->increment('stok', $distribusi->jumlah);
            $distribusi->delete();
        });

        $this->catatAktivitas('Hapus Distribusi', 'Distribusi '.$distribusi->kode.' dihapus, stok dikembalikan.');

        return redirect()->route('distribusi.index')
            ->with('sukses', 'Distribusi berhasil dihapus dan stok bantuan dikembalikan.');
    }

    /**
     * Aturan validasi distribusi. Saat ubah ($denganBantuan = false),
     * bantuan_id tidak ikut divalidasi karena bantuan tidak boleh diubah.
     */
    protected function aturan(bool $denganBantuan = true): array
    {
        $aturan = [
            'posko_id' => ['required', 'exists:posko,id'],
            'relawan_id' => ['required', 'exists:relawan,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_distribusi' => ['required', 'date'],
            'status' => ['required', 'in:diproses,terkirim,selesai'],
            'catatan' => ['nullable', 'string'],
        ];

        if ($denganBantuan) {
            $aturan['bantuan_id'] = ['required', 'exists:bantuan,id'];
        }

        return $aturan;
    }
}
