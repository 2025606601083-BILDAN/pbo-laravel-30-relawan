@extends('layouts.app')

@section('title', 'Relawan')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <form method="GET" action="{{ route('relawan.index') }}" class="flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau telepon..."
                   class="border rounded px-3 py-2 w-72 focus:outline-none focus:ring focus:ring-slate-300">
            <button type="submit" class="bg-slate-900 text-white px-4 py-2 rounded hover:bg-slate-700">Cari</button>
            @if (request('q'))
                <a href="{{ route('relawan.index') }}" class="px-4 py-2 rounded border hover:bg-white">Reset</a>
            @endif
        </form>
        <a href="{{ route('relawan.create') }}" class="bg-slate-900 text-white px-4 py-2 rounded hover:bg-slate-700">
            + Tambah Relawan
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="border-b text-left text-gray-500">
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Telepon</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Tanggal Bergabung</th>
                    <th class="px-4 py-3">Keahlian</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($relawan as $r)
                    <tr class="border-b last:border-0">
                        <td class="px-4 py-3 font-medium">{{ $r->nama }}</td>
                        <td class="px-4 py-3">{{ $r->telepon }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded text-xs {{ $r->status === 'aktif' ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700' }}">
                                {{ ucfirst($r->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($r->tanggal_bergabung)->format('d-m-Y') }}</td>
                        <td class="px-4 py-3">{{ $r->keahlian->pluck('nama')->join(', ') ?: '-' }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <a href="{{ route('relawan.edit', $r) }}" class="text-blue-600 hover:underline mr-3">Ubah</a>
                            <form method="POST" action="{{ route('relawan.destroy', $r) }}" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus relawan {{ $r->nama }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada data relawan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $relawan->links() }}
    </div>
@endsection
