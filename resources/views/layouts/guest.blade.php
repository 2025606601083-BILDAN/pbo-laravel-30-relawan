<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masuk') — Relawan Tanggap Bencana</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">
<div class="min-h-screen flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Relawan Tanggap Bencana</h1>
            <p class="text-sm text-gray-500 mt-1">Sistem Manajemen Relawan &amp; Tanggap Bencana</p>
        </div>

        <div class="bg-white shadow rounded-lg px-6 py-8">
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
    </div>
</div>
</body>
</html>
