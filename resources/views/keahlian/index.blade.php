@extends('layouts.app')

@section('title', 'Keahlian')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <form method="GET" action="{{ route('keahlian.index') }}" class="flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama keahlian..."
                   class="border rounded px-3 py-2 w-72 focus:outline-none focus:ring focus:ring-slate-300">
            <button type="submit" class="bg-slate-900 text-white px-4 py-2 rounded hover:bg-slate-700">Cari</button>
            @if (request('q'))
                <a href="{{ route('keahlian.index') }}" class="px-4 py-2 rounded border hover:bg-white">Reset</a>
            @endif
        </form>
        <a href="{{ route('keahlian.create') }}" class="bg-slate-900 text-white px-4 py-2 rounded hover:bg-slate-700">
            + Tambah Keahlian
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="border-b text-left text-gray-500">
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Deskripsi</th>
                    <th class="px-4 py-3">Jumlah Relawan</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($keahlian as $k)
                    <tr class="border-b last:border-0">
                        <td class="px-4 py-3 font-medium">{{ $k->nama }}</td>
                        <td class="px-4 py-3">{{ $k->deskripsi ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $k->relawan()->count() }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <a href="{{ route('keahlian.edit', $k) }}" class="text-blue-600 hover:underline mr-3">Ubah</a>
                            <form method="POST" action="{{ route('keahlian.destroy', $k) }}" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus keahlian {{ $k->nama }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-gray-500">Belum ada data keahlian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $keahlian->links() }}
    </div>
@endsection
