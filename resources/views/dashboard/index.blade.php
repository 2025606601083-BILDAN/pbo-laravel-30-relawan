@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    {{-- Kartu statistik — tiap kartu beda warna + ikon, angka dan variabel SAMA seperti sebelumnya --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow p-5 border-t-4 border-blue-500">
            <div class="flex items-center justify-between">
                <p class="text-sm text-gray-500">Total Relawan</p>
                <span class="text-2xl">🧑‍🤝‍🧑</span>
            </div>
            <p class="text-3xl font-bold mt-1 text-blue-600">{{ $totalRelawan }}</p>
            <p class="text-xs text-gray-400 mt-1">orang terdaftar</p>
        </div>
        <div class="bg-white rounded-xl shadow p-5 border-t-4 border-emerald-500">
            <div class="flex items-center justify-between">
                <p class="text-sm text-gray-500">Posko Aktif</p>
                <span class="text-2xl">⛺</span>
            </div>
            <p class="text-3xl font-bold mt-1 text-emerald-600">{{ $totalPoskoAktif }}</p>
            <p class="text-xs text-gray-400 mt-1">posko sedang beroperasi</p>
        </div>
        <div class="bg-white rounded-xl shadow p-5 border-t-4 border-amber-500">
            <div class="flex items-center justify-between">
                <p class="text-sm text-gray-500">Total Stok Bantuan</p>
                <span class="text-2xl">📦</span>
            </div>
            <p class="text-3xl font-bold mt-1 text-amber-600">{{ $totalStokBantuan }}</p>
            <p class="text-xs text-gray-400 mt-1">unit bantuan tersedia</p>
        </div>
        <div class="bg-white rounded-xl shadow p-5 border-t-4 border-rose-500">
            <div class="flex items-center justify-between">
                <p class="text-sm text-gray-500">Total Distribusi</p>
                <span class="text-2xl">🚚</span>
            </div>
            <p class="text-3xl font-bold mt-1 text-rose-600">{{ $totalDistribusi }}</p>
            <p class="text-xs text-gray-400 mt-1">kali bantuan disalurkan</p>
        </div>
    </div>

    {{-- Aksi cepat --}}
    <div class="flex flex-wrap gap-2 mb-6">
        <a href="{{ route('distribusi.create') }}" class="bg-rose-600 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-rose-700">+ Distribusi Baru</a>
        <a href="{{ route('relawan.create') }}" class="bg-white text-sm font-medium px-4 py-2 rounded-lg shadow hover:bg-gray-50">+ Tambah Relawan</a>
        <a href="{{ route('posko.create') }}" class="bg-white text-sm font-medium px-4 py-2 rounded-lg shadow hover:bg-gray-50">+ Tambah Posko</a>
    </div>

    {{-- Distribusi per wilayah — grafik batang CSS murni, tanpa library baru.
         Memakai variabel yang sama ($distribusiPerWilayah: wilayah, total, jumlah_kejadian). --}}
    <div class="bg-white rounded-xl shadow p-5 mb-6">
        <h2 class="text-lg font-semibold mb-1">Distribusi per Wilayah</h2>
        <p class="text-xs text-gray-400 mb-4">Total bantuan yang sudah disalurkan di tiap wilayah posko</p>
        @if ($distribusiPerWilayah->isEmpty())
            <p class="text-sm text-gray-500">Belum ada data distribusi.</p>
        @else
            @php $maks = $distribusiPerWilayah->max('total'); @endphp
            <div class="space-y-3">
                @foreach ($distribusiPerWilayah as $baris)
                    <div>
                        <div class="flex items-center justify-between text-sm mb-1">
                            <span class="font-medium">{{ $baris->wilayah }}</span>
                            <span class="text-gray-500">{{ $baris->total }} unit &middot; {{ $baris->jumlah_kejadian }} kejadian</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-3">
                            <div class="bg-rose-500 h-3 rounded-full" style="width: {{ $maks > 0 ? round($baris->total / $maks * 100) : 0 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Distribusi terbaru — tidak diubah, hanya sudut kartu dibuat senada --}}
    <div class="bg-white rounded-xl shadow p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold">Distribusi Terbaru</h2>
            <a href="{{ route('distribusi.index') }}" class="text-sm text-rose-600 font-medium underline">Lihat Semua</a>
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
