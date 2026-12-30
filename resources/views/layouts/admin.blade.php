<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin - Dipomelo Pindan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-[#1F2937] antialiased">
    <div class="flex min-h-screen">
        <aside id="adminSidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-[#F0F4FF] border-r border-blue-100 flex flex-col transform -translate-x-full md:translate-x-0 transition-transform duration-200">
            <div class="px-6 py-5">
                <a href="{{ url('/admin/dashboard') }}" class="text-lg font-bold text-primary">Dipomelo Pindan</a>
            </div>
            <nav class="flex-1 px-3 space-y-1 text-sm">
                @php
                    $adminMenu = [
                        ['label' => 'Dashboard', 'url' => url('/admin/dashboard'), 'active' => request()->is('admin/dashboard'), 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                        ['label' => 'Data Unit', 'url' => url('/admin/unit'), 'active' => request()->is('admin/unit*'), 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                        ['label' => 'Reservasi', 'url' => url('/admin/reservasi'), 'active' => request()->is('admin/reservasi*'), 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                        ['label' => 'Laporan', 'url' => url('/admin/laporan'), 'active' => request()->is('admin/laporan*'), 'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                    ];
                @endphp
                @foreach($adminMenu as $item)
                    <a href="{{ $item['url'] }}" class="flex items-center gap-3 px-3 py-2.5 rounded-full transition {{ $item['active'] ? 'bg-primary text-white' : 'text-gray-700 hover:bg-white' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $item['icon'] }}"/></svg>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
            <div class="p-4 border-t border-blue-100">
                <form method="POST" action="{{ url('/logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 w-full px-3 py-2.5 rounded-lg text-sm text-gray-700 hover:bg-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 md:ml-64 flex flex-col min-h-screen">
            <header class="bg-white border-b border-gray-100 h-14 flex items-center justify-between px-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <button type="button" id="adminMenuBtn" class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100" aria-label="Menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <span class="font-semibold text-gray-700">Admin</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-600 hidden sm:block">Admin</span>
                    <div class="w-9 h-9 rounded-full bg-primary text-white flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                </div>
            </header>
            <main class="flex-1 p-4 sm:p-6">
                @if(session('success'))
                    <div class="mb-4 rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-green-800 text-sm">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-red-800 text-sm">{{ session('error') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    <div id="adminOverlay" class="fixed inset-0 bg-black/30 z-30 hidden md:hidden"></div>

    <script>
        (function () {
            const btn = document.getElementById('adminMenuBtn');
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('adminOverlay');
            function open() { sidebar.classList.remove('-translate-x-full'); overlay.classList.remove('hidden'); }
            function close() { sidebar.classList.add('-translate-x-full'); overlay.classList.add('hidden'); }
            if (btn) btn.addEventListener('click', open);
            if (overlay) overlay.addEventListener('click', close);
        })();
    </script>
</body>
</html>