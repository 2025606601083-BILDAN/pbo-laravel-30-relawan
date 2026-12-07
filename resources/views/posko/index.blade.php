@extends('layouts.app')

@section('title', 'Posko')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <form method="GET" action="{{ route('posko.index') }}" class="flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, wilayah, atau jenis bencana..."
                   class="border rounded px-3 py-2 w-72 focus:outline-none focus:ring focus:ring-slate-300">
            <button type="submit" class="bg-slate-900 text-white px-4 py-2 rounded hover:bg-slate-700">Cari</button>
            @if (request('q'))
                <a href="{{ route('posko.index') }}" class="px-4 py-2 rounded border hover:bg-white">Reset</a>
            @endif
        </form>
        <a href="{{ route('posko.create') }}" class="bg-slate-900 text-white px-4 py-2 rounded hover:bg-slate-700">
            + Tambah Posko
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="border-b text-left text-gray-500">
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Wilayah</th>
                    <th class="px-4 py-3">Jenis Bencana</th>
                    <th class="px-4 py-3">Kapasitas</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Penanggung Jawab</th>
                    <th class="px-4 py-3">Telepon</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($posko as $p)
                    <tr class="border-b last:border-0">
                        <td class="px-4 py-3 font-medium">{{ $p->nama }}</td>
                        <td class="px-4 py-3">{{ $p->wilayah }}</td>
                        <td class="px-4 py-3">{{ $p->jenis_bencana }}</td>
                        <td class="px-4 py-3">{{ $p->kapasitas }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded text-xs {{ $p->status === 'aktif' ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700' }}">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">{{ $p->penanggung_jawab }}</td>
                        <td class="px-4 py-3">{{ $p->telepon }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <a href="{{ route('posko.edit', $p) }}" class="text-blue-600 hover:underline mr-3">Ubah</a>
                            <form method="POST" action="{{ route('posko.destroy', $p) }}" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus posko {{ $p->nama }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-6 text-center text-gray-500">Belum ada data posko.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $posko->links() }}
    </div>
@endsection
