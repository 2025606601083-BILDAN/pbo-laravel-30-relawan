@extends('layouts.app')

@section('title', 'Ubah Relawan')

@section('content')
    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <form method="POST" action="{{ route('relawan.update', $relawan) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="nama" class="block text-sm font-medium mb-1">Nama</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $relawan->nama) }}" required
                       class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
                @error('nama') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="telepon" class="block text-sm font-medium mb-1">Telepon</label>
                    <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $relawan->telepon) }}" required
                           class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
                    @error('telepon') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="tanggal_bergabung" class="block text-sm font-medium mb-1">Tanggal Bergabung</label>
                    <input type="date" id="tanggal_bergabung" name="tanggal_bergabung"
                           value="{{ old('tanggal_bergabung', \Carbon\Carbon::parse($relawan->tanggal_bergabung)->format('Y-m-d')) }}" required
                           class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
                    @error('tanggal_bergabung') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="alamat" class="block text-sm font-medium mb-1">Alamat</label>
                <textarea id="alamat" name="alamat" rows="2"
                          class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">{{ old('alamat', $relawan->alamat) }}</textarea>
                @error('alamat') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="status" class="block text-sm font-medium mb-1">Status</label>
                <select id="status" name="status" required
                        class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
                    <option value="aktif" {{ old('status', $relawan->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ old('status', $relawan->status) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                @error('status') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <p class="text-sm font-medium mb-2">Keahlian</p>
                @if ($semuaKeahlian->isEmpty())
                    <p class="text-sm text-gray-500">Belum ada data keahlian. Tambahkan dulu di menu Keahlian.</p>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        @foreach ($semuaKeahlian as $k)
                            <label class="flex items-center gap-2 border rounded px-3 py-2 cursor-pointer hover:bg-gray-50">
                                <input type="checkbox" name="keahlian[]" value="{{ $k->id }}"
                                       {{ in_array($k->id, old('keahlian', $relawan->keahlian->pluck('id')->toArray())) ? 'checked' : '' }}>
                                <span class="text-sm">{{ $k->nama }}</span>
                            </label>
                        @endforeach
                    </div>
                @endif
                @error('keahlian') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-slate-900 text-white px-5 py-2 rounded hover:bg-slate-700">Simpan Perubahan</button>
                <a href="{{ route('relawan.index') }}" class="px-5 py-2 rounded border hover:bg-white">Batal</a>
            </div>
        </form>
    </div>
@endsection
