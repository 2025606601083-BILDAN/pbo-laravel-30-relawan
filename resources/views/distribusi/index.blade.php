@extends('layouts.app')

@section('title', 'Distribusi')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <form method="GET" action="{{ route('distribusi.index') }}" class="flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode distribusi..."
                   class="border rounded px-3 py-2 w-72 focus:outline-none focus:ring focus:ring-slate-300">
            <button type="submit" class="bg-slate-900 text-white px-4 py-2 rounded hover:bg-slate-700">Cari</button>
            @if (request('q'))
                <a href="{{ route('distribusi.index') }}" class="px-4 py-2 rounded border hover:bg-white">Reset</a>
            @endif
        </form>
        <a href="{{ route('distribusi.create') }}" class="bg-slate-900 text-white px-4 py-2 rounded hover:bg-slate-700">
            + Buat Distribusi
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="border-b text-left text-gray-500">
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Posko</th>
                    <th class="px-4 py-3">Bantuan</th>
                    <th class="px-4 py-3">Relawan Pengirim</th>
                    <th class="px-4 py-3">Jumlah</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($distribusi as $d)
                    <tr class="border-b last:border-0">
                        <td class="px-4 py-3 font-medium">{{ $d->kode }}</td>
                        <td class="px-4 py-3">{{ $d->posko->nama ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $d->bantuan->nama ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $d->relawan->nama ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $d->jumlah }} {{ $d->bantuan->satuan ?? '' }}</td>
                        <td class="px-4 py-3">{{ $d->tanggal_distribusi->format('d-m-Y') }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded text-xs
                                @if ($d->status === 'selesai') bg-green-100 text-green-800
                                @elseif ($d->status === 'terkirim') bg-blue-100 text-blue-800
                                @else bg-yellow-100 text-yellow-800 @endif">
                                {{ ucfirst($d->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <a href="{{ route('distribusi.show', $d) }}" class="text-slate-700 hover:underline mr-3">Lihat</a>
                            <a href="{{ route('distribusi.edit', $d) }}" class="text-blue-600 hover:underline mr-3">Ubah</a>
                            <form method="POST" action="{{ route('distribusi.destroy', $d) }}" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus distribusi {{ $d->kode }}? Stok bantuan akan dikembalikan.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-6 text-center text-gray-500">Belum ada data distribusi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $distribusi->links() }}
    </div>
@endsection
