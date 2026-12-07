@extends('layouts.app')

@section('title', 'Ubah Keahlian')

@section('content')
    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <form method="POST" action="{{ route('keahlian.update', $keahlian) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="nama" class="block text-sm font-medium mb-1">Nama Keahlian</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $keahlian->nama) }}" required
                       class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
                @error('nama') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="deskripsi" class="block text-sm font-medium mb-1">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3"
                          class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">{{ old('deskripsi', $keahlian->deskripsi) }}</textarea>
                @error('deskripsi') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-slate-900 text-white px-5 py-2 rounded hover:bg-slate-700">Simpan Perubahan</button>
                <a href="{{ route('keahlian.index') }}" class="px-5 py-2 rounded border hover:bg-white">Batal</a>
            </div>
        </form>
    </div>
@endsection
