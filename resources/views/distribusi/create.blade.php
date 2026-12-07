@extends('layouts.app')

@section('title', 'Buat Distribusi')

@section('content')
    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <form method="POST" action="{{ route('distribusi.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="posko_id" class="block text-sm font-medium mb-1">Posko Tujuan</label>
                <select id="posko_id" name="posko_id" required
                        class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
                    <option value="">-- Pilih Posko --</option>
                    @foreach ($posko as $p)
                        <option value="{{ $p->id }}" {{ old('posko_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->nama }} ({{ $p->wilayah }})
                        </option>
                    @endforeach
                </select>
                @error('posko_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="bantuan_id" class="block text-sm font-medium mb-1">Bantuan</label>
                <select id="bantuan_id" name="bantuan_id" required
                        class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
                    <option value="">-- Pilih Bantuan --</option>
                    @foreach ($bantuan as $b)
                        <option value="{{ $b->id }}" {{ old('bantuan_id') == $b->id ? 'selected' : '' }}>
                            {{ $b->nama }} (stok: {{ $b->stok }} {{ $b->satuan }})
                        </option>
                    @endforeach
                </select>
                @error('bantuan_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="relawan_id" class="block text-sm font-medium mb-1">Relawan Pengirim</label>
                <select id="relawan_id" name="relawan_id" required
                        class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
                    <option value="">-- Pilih Relawan --</option>
                    @foreach ($relawan as $r)
                        <option value="{{ $r->id }}" {{ old('relawan_id') == $r->id ? 'selected' : '' }}>
                            {{ $r->nama }}
                        </option>
                    @endforeach
                </select>
                @error('relawan_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="jumlah" class="block text-sm font-medium mb-1">Jumlah</label>
                    <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah') }}" min="1" required
                           class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
                    @error('jumlah') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="tanggal_distribusi" class="block text-sm font-medium mb-1">Tanggal Distribusi</label>
                    <input type="date" id="tanggal_distribusi" name="tanggal_distribusi" value="{{ old('tanggal_distribusi') }}" required
                           class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
                    @error('tanggal_distribusi') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="status" class="block text-sm font-medium mb-1">Status</label>
                <select id="status" name="status" required
                        class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
                    <option value="diproses" {{ old('status') === 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="terkirim" {{ old('status') === 'terkirim' ? 'selected' : '' }}>Terkirim</option>
                    <option value="selesai" {{ old('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
                @error('status') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="catatan" class="block text-sm font-medium mb-1">Catatan</label>
                <textarea id="catatan" name="catatan" rows="2"
                          class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">{{ old('catatan') }}</textarea>
                @error('catatan') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-slate-900 text-white px-5 py-2 rounded hover:bg-slate-700">Simpan</button>
                <a href="{{ route('distribusi.index') }}" class="px-5 py-2 rounded border hover:bg-white">Batal</a>
            </div>
        </form>
    </div>
@endsection
