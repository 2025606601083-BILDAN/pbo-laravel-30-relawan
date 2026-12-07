@extends('layouts.guest')

@section('title', 'Daftar')

@section('content')
    <h2 class="text-xl font-semibold mb-6">Buat Akun Baru</h2>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium mb-1">Nama Lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                   class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
            @error('name')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium mb-1">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                   class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
            @error('email')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium mb-1">Kata Sandi</label>
            <input type="password" id="password" name="password" required
                   class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
            <p class="text-xs text-gray-500 mt-1">Minimal 8 karakter.</p>
            @error('password')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium mb-1">Konfirmasi Kata Sandi</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required
                   class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
        </div>

        <button type="submit"
                class="w-full bg-slate-900 text-white py-2 rounded hover:bg-slate-700 font-medium">
            Daftar
        </button>
    </form>

    <p class="text-sm text-center text-gray-500 mt-6">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="text-slate-900 font-medium underline">Masuk di sini</a>
    </p>
@endsection
