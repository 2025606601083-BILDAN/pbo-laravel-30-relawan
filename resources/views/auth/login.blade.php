@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <h2 class="text-xl font-semibold mb-6">Masuk ke Akun</h2>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium mb-1">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
            @error('email')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium mb-1">Kata Sandi</label>
            <input type="password" id="password" name="password" required
                   class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-slate-300">
            @error('password')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
                class="w-full bg-slate-900 text-white py-2 rounded hover:bg-slate-700 font-medium">
            Masuk
        </button>
    </form>

    <p class="text-sm text-center text-gray-500 mt-6">
        Belum punya akun?
        <a href="{{ route('register') }}" class="text-slate-900 font-medium underline">Daftar di sini</a>
    </p>
@endsection
