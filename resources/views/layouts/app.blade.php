<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Relawan Tanggap Bencana</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">
<div class="flex min-h-screen">
    {{-- Sidebar --}}
    <aside class="w-64 bg-slate-900 text-white flex flex-col shrink-0">
        <div class="px-5 py-5 border-b border-slate-700">
            <p class="text-lg font-bold leading-tight">Relawan Tanggap Bencana</p>
            <p class="text-xs text-slate-400 mt-1">Sistem Manajemen Relawan</p>
        </div>
        <nav class="flex-1 px-3 py-4 space-y-1 text-sm">
            <a href="{{ route('dashboard') }}"
               class="block px-3 py-2 rounded {{ request()->routeIs('dashboard') ? 'bg-slate-700 font-semibold' : 'hover:bg-slate-800' }}">
                Dashboard
            </a>
            <a href="{{ route('posko.index') }}"
               class="block px-3 py-2 rounded {{ request()->routeIs('posko*') ? 'bg-slate-700 font-semibold' : 'hover:bg-slate-800' }}">
                Posko
            </a>
            <a href="{{ route('relawan.index') }}"
               class="block px-3 py-2 rounded {{ request()->routeIs('relawan*') ? 'bg-slate-700 font-semibold' : 'hover:bg-slate-800' }}">
                Relawan
            </a>
            <a href="{{ route('keahlian.index') }}"
               class="block px-3 py-2 rounded {{ request()->routeIs('keahlian*') ? 'bg-slate-700 font-semibold' : 'hover:bg-slate-800' }}">
                Keahlian
            </a>
            <a href="{{ route('bantuan.index') }}"
               class="block px-3 py-2 rounded {{ request()->routeIs('bantuan*') ? 'bg-slate-700 font-semibold' : 'hover:bg-slate-800' }}">
                Bantuan
            </a>
            <a href="{{ route('distribusi.index') }}"
               class="block px-3 py-2 rounded {{ request()->routeIs('distribusi*') ? 'bg-slate-700 font-semibold' : 'hover:bg-slate-800' }}">
                Distribusi
            </a>
        </nav>
        <div class="px-5 py-4 border-t border-slate-700 text-xs text-slate-400">
            {{ auth()->user()->name ?? '' }} ({{ auth()->user()->role ?? '' }})
        </div>
    </aside>

    {{-- Konten utama --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white shadow px-6 py-4 flex items-center justify-between">
            <h1 class="text-xl font-semibold">@yield('title', 'Dashboard')</h1>
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-600">{{ auth()->user()->name ?? '' }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="text-sm bg-slate-900 text-white px-3 py-1.5 rounded hover:bg-slate-700">
                        Keluar
                    </button>
                </form>
            </div>
        </header>

        <main class="p-6">
            @if (session('sukses'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded">
                    {{ session('sukses') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded">
                    <p class="font-semibold mb-1">Terjadi kesalahan:</p>
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
