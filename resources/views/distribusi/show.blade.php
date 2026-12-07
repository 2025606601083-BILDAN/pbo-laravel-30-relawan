@extends('layouts.app')

@section('title', 'Detail Distribusi')

@section('content')
    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-lg font-semibold">{{ $distribusi->kode }}</h2>
            <span class="px-2 py-1 rounded text-xs
                @if ($distribusi->status === 'selesai') bg-green-100 text-green-800
                @elseif ($distribusi->status === 'terkirim') bg-blue-100 text-blue-800
                @else bg-yellow-100 text-yellow-800 @endif">
                {{ ucfirst($distribusi->status) }}
            </span>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
            <div>
                <dt class="text-gray-500">Posko Tujuan</dt>
                <dd class="font-medium mt-0.5">{{ $distribusi->posko->nama ?? '-' }}</dd>
                <dd class="text-gray-600">{{ $distribusi->posko->wilayah ?? '' }} — {{ $distribusi->posko->alamat ?? '' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Relawan Pengirim</dt>
                <dd class="font-medium mt-0.5">{{ $distribusi->relawan->nama ?? '-' }}</dd>
                <dd class="text-gray-600">{{ $distribusi->relawan->telepon ?? '' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Bantuan</dt>
                <dd class="font-medium mt-0.5">{{ $distribusi->bantuan->nama ?? '-' }}</dd>
                <dd class="text-gray-600">{{ ucfirst($distribusi->bantuan->kategori ?? '-') }} — {{ $distribusi->bantuan->satuan ?? '' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Jumlah</dt>
                <dd class="font-medium mt-0.5">{{ $distribusi->jumlah }} {{ $distribusi->bantuan->satuan ?? '' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Tanggal Distribusi</dt>
                <dd class="font-medium mt-0.5">{{ $distribusi->tanggal_distribusi->format('d-m-Y') }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Catatan</dt>
                <dd class="font-medium mt-0.5">{{ $distribusi->catatan ?? '-' }}</dd>
            </div>
        </dl>

        <div class="mt-6 border-t pt-4">
            <h3 class="font-semibold mb-2">Stok Bantuan Saat Ini</h3>
            @if ($distribusi->bantuan)
                <p class="text-sm">
                    Stok <strong>{{ $distribusi->bantuan->nama }}</strong>:
                    <strong>{{ $distribusi->bantuan->stok }} {{ $distribusi->bantuan->satuan }}</strong>
                    @if ($distribusi->bantuan->isStokMenipis())
                        <span class="ml-1 px-2 py-0.5 rounded text-xs bg-red-100 text-red-800">Stok menipis (minimum {{ $distribusi->bantuan->stok_minimum }})</span>
                    @else
                        <span class="ml-1 px-2 py-0.5 rounded text-xs bg-green-100 text-green-800">Stok aman (minimum {{ $distribusi->bantuan->stok_minimum }})</span>
                    @endif
                </p>
            @else
                <p class="text-sm text-gray-500">Data bantuan tidak tersedia.</p>
            @endif
        </div>

        <div class="flex gap-3 mt-6">
            <a href="{{ route('distribusi.edit', $distribusi) }}" class="bg-slate-900 text-white px-5 py-2 rounded hover:bg-slate-700 text-sm">Ubah</a>
            <a href="{{ route('distribusi.index') }}" class="px-5 py-2 rounded border hover:bg-white text-sm">Kembali</a>
        </div>
    </div>
@endsection
