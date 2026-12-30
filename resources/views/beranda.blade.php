@extends('layouts.app')

@php
    $heroImage = file_exists(public_path('images/panorama-dipomelo-hd.jpg'))
        ? asset('images/panorama-dipomelo-hd.jpg')
        : asset('images/dipomelopindan.png');
@endphp

@section('title', 'Beranda')

@section('content')
<style>
    #hero .bg-cover { background-position: 80% center; }
    @media (min-width: 640px) { #hero .bg-cover { background-position: 75% center; } }
</style>
<div id="hero" class="relative w-full overflow-hidden" style="height: calc(100dvh - var(--nav-h, 64px)); min-height: 520px;">
    <div class="absolute inset-0 bg-cover" role="img" aria-label="Panorama Objek Wisata Dipomelo Pindan" style="background-image: url('{{ $heroImage }}'); background-size: cover; background-repeat: no-repeat;"></div>
    <div class="absolute inset-0" style="background-image: linear-gradient(to right, rgba(0,0,0,0.60), rgba(0,0,0,0.05)), linear-gradient(to top, rgba(0,0,0,0.45), transparent); background-size: cover, cover; background-position: center, center; background-repeat: no-repeat;"></div>

    <div class="relative z-10 h-full flex flex-col">
        <div class="flex-1 flex items-center">
            <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-[640px] text-white">
                    <p class="text-sm font-semibold tracking-[0.25em] uppercase text-white/85 mb-4">KAPALA PITU · TORAJA UTARA</p>
                    <h1 class="text-[2.5rem] sm:text-[3rem] md:text-[4.5rem] leading-[1.05] mb-4" style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600;">
                        Menginap di atas awan,<br>di tanah Toraja.
                    </h1>
                    <p class="text-[1.125rem] text-white/90 mb-6 max-w-[640px]" style="display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;">
                        Pesan Tongkonan, Alang, villa, pondok, dan camping ground Dipomelo Pindan secara online, lengkap dengan cek ketersediaan tanggal.
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ url('/unit') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#1F6B4A] text-white font-medium hover:bg-[#0F5132] transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Lihat Katalog Unit
                        </a>
                        @auth
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ url('/admin/dashboard') }}" class="inline-flex items-center px-6 py-3 rounded-full border border-white/40 bg-white/10 text-white font-medium hover:bg-white/20 transition">Dashboard</a>
                            @else
                                <a href="{{ url('/reservasi') }}" class="inline-flex items-center px-6 py-3 rounded-full border border-white/40 bg-white/10 text-white font-medium hover:bg-white/20 transition">Reservasi Saya</a>
                            @endif
                        @else
                            <a href="{{ url('/login') }}" class="inline-flex items-center px-6 py-3 rounded-full border border-white/40 bg-white/10 text-white font-medium hover:bg-white/20 transition">Masuk</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        <div class="border-t border-white/30">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <div class="grid grid-cols-3 gap-4 text-white">
                    <div>
                        <div class="text-2xl sm:text-3xl md:text-4xl font-serif">{{ $jumlahUnitAktif }}</div>
                        <div class="text-xs sm:text-sm text-white/70 mt-1">unit</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl md:text-4xl font-serif">{{ $jumlahJenisUnit }}</div>
                        <div class="text-xs sm:text-sm text-white/70 mt-1">jenis unit</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl md:text-4xl font-serif">1.500 m</div>
                        <div class="text-xs sm:text-sm text-white/70 mt-1">ketinggian</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    function measure() {
        var nav = document.querySelector('nav');
        if (nav) {
            document.documentElement.style.setProperty('--nav-h', nav.offsetHeight + 'px');
        }
    }
    measure();
    window.addEventListener('resize', measure);
})();
</script>
@endsection