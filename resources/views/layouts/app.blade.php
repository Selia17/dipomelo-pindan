<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dipomelo Pindan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen text-[#1F2937] antialiased {{ request()->is('login') ? 'bg-[#F8FAFC]' : 'bg-white' }}">
    @if(request()->is('login'))
        <div class="bg-white h-16 flex items-center px-4 sm:px-6 lg:px-8">
            <a href="{{ url('/') }}" aria-label="Kembali ke beranda" title="Kembali ke beranda" class="w-10 h-10 rounded-full bg-[#1F6B4A] text-white flex items-center justify-center hover:bg-[#E8F2ED] hover:text-[#1F6B4A] transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
        </div>
    @else
        <nav class="bg-white border-b border-gray-100 sticky top-0 z-40">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <div class="flex items-center gap-3">
                        <button type="button" id="mobileMenuBtn" class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100" aria-label="Menu">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                        <a href="{{ url('/') }}" class="text-lg font-bold text-primary">Dipomelo Pindan</a>
                    </div>

                    <div class="hidden md:flex items-center gap-2">
                        @php
                            $navItems = [
                                ['label' => 'Beranda', 'url' => url('/'), 'active' => request()->is('/')],
                                ['label' => 'Katalog Unit', 'url' => url('/unit'), 'active' => request()->is('unit*')],
                            ];
                            if (auth()->check() && auth()->user()->role !== 'admin') {
                                $navItems[] = ['label' => 'Reservasi Saya', 'url' => url('/reservasi'), 'active' => request()->is('reservasi*')];
                            }
                        @endphp
                        @foreach($navItems as $item)
                            <a href="{{ $item['url'] }}" class="px-4 py-2 rounded-full text-sm font-medium transition {{ $item['active'] ? 'bg-primary text-white' : 'text-gray-600 hover:text-primary' }}">
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </div>

                    <div class="flex items-center gap-3">
                        @auth
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ url('/admin/dashboard') }}" class="text-sm text-gray-600 hover:text-primary">Admin</a>
                            @else
                                <div class="flex items-center gap-2">
                                    <div class="w-9 h-9 rounded-full bg-primary text-white flex items-center justify-center">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    </div>
                                    <span class="text-sm font-medium hidden sm:block">{{ auth()->user()->name }}</span>
                                </div>
                            @endif
                            <form method="POST" action="{{ url('/logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-sm text-gray-500 hover:text-primary">Keluar</button>
                            </form>
                        @else
                            <a href="{{ url('/login') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-primary">Masuk</a>
                            <a href="{{ url('/register') }}" class="px-4 py-2 rounded-lg text-sm font-medium bg-primary text-white hover:bg-primary-dark">Daftar</a>
                        @endauth
                    </div>
                </div>

                <div id="mobileMenu" class="md:hidden hidden pb-3">
                    <div class="flex flex-col gap-1">
                        <a href="{{ url('/') }}" class="px-3 py-2 rounded-lg text-sm {{ request()->is('/') ? 'bg-primary text-white' : 'text-gray-700 hover:bg-gray-100' }}">Beranda</a>
                        <a href="{{ url('/unit') }}" class="px-3 py-2 rounded-lg text-sm {{ request()->is('unit*') ? 'bg-primary text-white' : 'text-gray-700 hover:bg-gray-100' }}">Katalog Unit</a>
                        @auth
                            @if(auth()->user()->role !== 'admin')
                                <a href="{{ url('/reservasi') }}" class="px-3 py-2 rounded-lg text-sm {{ request()->is('reservasi*') ? 'bg-primary text-white' : 'text-gray-700 hover:bg-gray-100' }}">Reservasi Saya</a>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
    @endif

    @if(request()->is('/') || request()->is('login'))
        @yield('content')
    @else
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            @if(session('success'))
                <div class="mb-4 rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-green-800 text-sm">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-red-800 text-sm">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-red-800 text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    @endif

    <script>
        (function () {
            const btn = document.getElementById('mobileMenuBtn');
            const menu = document.getElementById('mobileMenu');
            if (btn && menu) {
                btn.addEventListener('click', function () { menu.classList.toggle('hidden'); });
            }
        })();
    </script>
</body>
</html>