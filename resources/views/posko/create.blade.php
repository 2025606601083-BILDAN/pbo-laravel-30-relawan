@extends('layouts.app')

@section('title', 'Tambah Posko')

@section('content')
    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <form method="POST" action="{{ route('posko.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="nama" class="block text-sm font-medium mb-1">Nama Posko</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required
                       class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
                @error('nama') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="alamat" class="block text-sm font-medium mb-1">Alamat</label>
                <textarea id="alamat" name="alamat" rows="2" required
                          class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">{{ old('alamat') }}</textarea>
                @error('alamat') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="wilayah" class="block text-sm font-medium mb-1">Wilayah</label>
                    <input type="text" id="wilayah" name="wilayah" value="{{ old('wilayah') }}" required
                           class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
                    @error('wilayah') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="jenis_bencana" class="block text-sm font-medium mb-1">Jenis Bencana</label>
                    <input type="text" id="jenis_bencana" name="jenis_bencana" value="{{ old('jenis_bencana') }}" required
                           class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
                    @error('jenis_bencana') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="kapasitas" class="block text-sm font-medium mb-1">Kapasitas (orang)</label>
                    <input type="number" id="kapasitas" name="kapasitas" value="{{ old('kapasitas') }}" min="1" required
                           class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
                    @error('kapasitas') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium mb-1">Status</label>
                    <select id="status" name="status" required
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
                        <option value="aktif" {{ old('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="penanggung_jawab" class="block text-sm font-medium mb-1">Penanggung Jawab</label>
                    <input type="text" id="penanggung_jawab" name="penanggung_jawab" value="{{ old('penanggung_jawab') }}" required
                           class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
                    @error('penanggung_jawab') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="telepon" class="block text-sm font-medium mb-1">Telepon</label>
                    <input type="text" id="telepon" name="telepon" value="{{ old('telepon') }}" required
                           class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
                    @error('telepon') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-slate-900 text-white px-5 py-2 rounded hover:bg-slate-700">Simpan</button>
                <a href="{{ route('posko.index') }}" class="px-5 py-2 rounded border hover:bg-white">Batal</a>
            </div>
        </form>
    </div>
@endsection
