@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <h2 class="text-xl font-semibold mb-6">Masuk ke Akun</h2>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium mb-1">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-rose-300">
            @error('email')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium mb-1">Kata Sandi</label>
            <input type="password" id="password" name="password" required
                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-rose-300">
            @error('password')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
                class="w-full bg-rose-600 text-white py-2.5 rounded-lg hover:bg-rose-700 font-medium">
            Masuk
        </button>
    </form>

    {{-- Akun demo, supaya dosen / penonton video bisa langsung masuk tanpa menebak --}}
    <div class="mt-6 bg-slate-50 border border-slate-200 rounded-lg px-4 py-3 text-sm text-gray-600">
        <p class="font-semibold text-slate-700 mb-1">Akun demo</p>
        <p>Admin: admin@relawan.id &middot; Relawan: relawan@relawan.id</p>
        <p>Kata sandi: password</p>
    </div>

    <p class="text-sm text-center text-gray-500 mt-6">
        Belum punya akun?
        <a href="{{ route('register') }}" class="text-rose-600 font-medium underline">Daftar di sini</a>
    </p>
@endsection
