@extends('layouts.app')

@section('title', 'Ubah Bantuan')

@section('content')
    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <form method="POST" action="{{ route('bantuan.update', $bantuan) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="nama" class="block text-sm font-medium mb-1">Nama Bantuan</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $bantuan->nama) }}" required
                       class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
                @error('nama') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="kategori" class="block text-sm font-medium mb-1">Kategori</label>
                    <select id="kategori" name="kategori" required
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
                        <option value="medis" {{ old('kategori', $bantuan->kategori) === 'medis' ? 'selected' : '' }}>Medis</option>
                        <option value="makanan" {{ old('kategori', $bantuan->kategori) === 'makanan' ? 'selected' : '' }}>Makanan</option>
                        <option value="logistik" {{ old('kategori', $bantuan->kategori) === 'logistik' ? 'selected' : '' }}>Logistik</option>
                    </select>
                    @error('kategori') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="satuan" class="block text-sm font-medium mb-1">Satuan</label>
                    <input type="text" id="satuan" name="satuan" value="{{ old('satuan', $bantuan->satuan) }}" required
                           class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
                    @error('satuan') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="stok" class="block text-sm font-medium mb-1">Stok</label>
                    <input type="number" id="stok" name="stok" value="{{ old('stok', $bantuan->stok) }}" min="0" required
                           class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
                    @error('stok') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="stok_minimum" class="block text-sm font-medium mb-1">Stok Minimum</label>
                    <input type="number" id="stok_minimum" name="stok_minimum" value="{{ old('stok_minimum', $bantuan->stok_minimum) }}" min="0" required
                           class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
                    @error('stok_minimum') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-slate-900 text-white px-5 py-2 rounded hover:bg-slate-700">Simpan Perubahan</button>
                <a href="{{ route('bantuan.index') }}" class="px-5 py-2 rounded border hover:bg-white">Batal</a>
            </div>
        </form>
    </div>
@endsection
