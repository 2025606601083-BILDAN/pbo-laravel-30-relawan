<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masuk') — Relawan Tanggap Bencana</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-gray-800">
{{-- Pita aksen merah di atas, supaya halaman login langsung terasa bertema tanggap bencana --}}
<div class="h-2 bg-gradient-to-r from-rose-600 via-amber-500 to-rose-600"></div>
<div class="min-h-screen flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <p class="text-4xl mb-2">🚨</p>
            <h1 class="text-2xl font-bold text-slate-900">Relawan Tanggap Bencana</h1>
            <p class="text-sm text-gray-500 mt-1">Sistem Manajemen Relawan &amp; Tanggap Bencana</p>
        </div>

        <div class="bg-white shadow-lg rounded-xl px-6 py-8">
            @if ($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>

        <p class="text-xs text-center text-gray-400 mt-6">Tema 30 — Sistem Manajemen Relawan &amp; Tanggap Bencana</p>
    </div>
</div>
</body>
</html>
