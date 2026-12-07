@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    {{-- Kartu statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-5">
            <p class="text-sm text-gray-500">Total Relawan</p>
            <p class="text-3xl font-bold mt-1">{{ $totalRelawan }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-5">
            <p class="text-sm text-gray-500">Posko Aktif</p>
            <p class="text-3xl font-bold mt-1">{{ $totalPoskoAktif }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-5">
            <p class="text-sm text-gray-500">Total Stok Bantuan</p>
            <p class="text-3xl font-bold mt-1">{{ $totalStokBantuan }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-5">
            <p class="text-sm text-gray-500">Total Distribusi</p>
            <p class="text-3xl font-bold mt-1">{{ $totalDistribusi }}</p>
        </div>
    </div>

    {{-- Distribusi per wilayah --}}
    <div class="bg-white rounded-lg shadow p-5 mb-6">
        <h2 class="text-lg font-semibold mb-4">Distribusi per Wilayah</h2>
        @if ($distribusiPerWilayah->isEmpty())
            <p class="text-sm text-gray-500">Belum ada data distribusi.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b text-left text-gray-500">
                            <th class="py-2 pr-4">Wilayah</th>
                            <th class="py-2 pr-4">Total Bantuan Didistribusikan</th>
                            <th class="py-2">Jumlah Kejadian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($distribusiPerWilayah as $baris)
                            <tr class="border-b last:border-0">
                                <td class="py-2 pr-4 font-medium">{{ $baris->wilayah }}</td>
                                <td class="py-2 pr-4">{{ $baris->total }}</td>
                                <td class="py-2">{{ $baris->jumlah_kejadian }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Distribusi terbaru --}}
    <div class="bg-white rounded-lg shadow p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold">Distribusi Terbaru</h2>
            <a href="{{ route('distribusi.index') }}" class="text-sm text-slate-900 underline">Lihat Semua</a>
        </div>
        @if ($distribusiTerbaru->isEmpty())
            <p class="text-sm text-gray-500">Belum ada data distribusi.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b text-left text-gray-500">
                            <th class="py-2 pr-4">Kode</th>
                            <th class="py-2 pr-4">Posko</th>
                            <th class="py-2 pr-4">Bantuan</th>
                            <th class="py-2 pr-4">Jumlah</th>
                            <th class="py-2 pr-4">Tanggal</th>
                            <th class="py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($distribusiTerbaru as $d)
                            <tr class="border-b last:border-0">
                                <td class="py-2 pr-4 font-medium">{{ $d->kode }}</td>
                                <td class="py-2 pr-4">{{ $d->posko->nama ?? '-' }}</td>
                                <td class="py-2 pr-4">{{ $d->bantuan->nama ?? '-' }}</td>
                                <td class="py-2 pr-4">{{ $d->jumlah }}</td>
                                <td class="py-2 pr-4">{{ $d->tanggal_distribusi->format('d-m-Y') }}</td>
                                <td class="py-2">
                                    <span class="px-2 py-0.5 rounded text-xs
                                        @if ($d->status === 'selesai') bg-green-100 text-green-800
                                        @elseif ($d->status === 'terkirim') bg-blue-100 text-blue-800
                                        @else bg-yellow-100 text-yellow-800 @endif">
                                        {{ ucfirst($d->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
