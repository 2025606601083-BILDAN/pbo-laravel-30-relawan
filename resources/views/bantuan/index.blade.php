@extends('layouts.app')

@section('title', 'Bantuan')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <form method="GET" action="{{ route('bantuan.index') }}" class="flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau kategori..."
                   class="border rounded px-3 py-2 w-72 focus:outline-none focus:ring focus:ring-slate-300">
            <button type="submit" class="bg-slate-900 text-white px-4 py-2 rounded hover:bg-slate-700">Cari</button>
            @if (request('q'))
                <a href="{{ route('bantuan.index') }}" class="px-4 py-2 rounded border hover:bg-white">Reset</a>
            @endif
        </form>
        <a href="{{ route('bantuan.create') }}" class="bg-slate-900 text-white px-4 py-2 rounded hover:bg-slate-700">
            + Tambah Bantuan
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="border-b text-left text-gray-500">
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Satuan</th>
                    <th class="px-4 py-3">Stok</th>
                    <th class="px-4 py-3">Stok Minimum</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bantuan as $b)
                    <tr class="border-b last:border-0">
                        <td class="px-4 py-3 font-medium">{{ $b->nama }}</td>
                        <td class="px-4 py-3">{{ ucfirst($b->kategori) }}</td>
                        <td class="px-4 py-3">{{ $b->satuan }}</td>
                        <td class="px-4 py-3">
                            {{ $b->stok }}
                            @if ($b->isStokMenipis())
                                <span class="ml-1 px-2 py-0.5 rounded text-xs bg-red-100 text-red-800">Menipis</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">{{ $b->stok_minimum }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <a href="{{ route('bantuan.edit', $b) }}" class="text-blue-600 hover:underline mr-3">Ubah</a>
                            <form method="POST" action="{{ route('bantuan.destroy', $b) }}" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus bantuan {{ $b->nama }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada data bantuan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $bantuan->links() }}
    </div>
@endsection
