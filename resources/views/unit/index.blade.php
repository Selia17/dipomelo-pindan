@extends('layouts.app')

@section('title', 'Katalog Unit')

@section('content')
    <section class="rounded-2xl bg-gradient-to-r from-blue-100 to-green-100 p-8 sm:p-10 mb-6 flex flex-col items-center justify-center text-center">
        <p class="text-xs font-semibold tracking-widest text-primary uppercase mb-2">Katalog Penginapan</p>
        <h1 class="text-3xl sm:text-4xl font-bold text-[#1F2937] mb-1">Dipomelo Pindan</h1>
        <p class="text-gray-600 max-w-xl">Panorama negeri di atas awan</p>
    </section>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6 mb-8 -mt-12 relative z-10">
        <form method="GET" action="{{ url('/unit') }}" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 items-end">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal masuk</label>
                <input type="date" name="tanggal_masuk" value="{{ $masuk ?? '' }}" class="w-full rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal keluar</label>
                <input type="date" name="tanggal_keluar" value="{{ $keluar ?? '' }}" class="w-full rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Jenis unit</label>
                <select name="jenis" class="w-full rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5">
                    <option value="">Semua</option>
                    <option value="tongkonan" {{ ($jenis ?? '')=='tongkonan'?'selected':'' }}>Tongkonan</option>
                    <option value="alang" {{ ($jenis ?? '')=='alang'?'selected':'' }}>Alang</option>
                    <option value="villa" {{ ($jenis ?? '')=='villa'?'selected':'' }}>Villa</option>
                    <option value="camping" {{ ($jenis ?? '')=='camping'?'selected':'' }}>Camping</option>
                </select>
            </div>
            <button type="submit" class="bg-primary text-white px-6 py-2.5 rounded-lg font-medium hover:bg-primary-dark">Cari</button>
        </form>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 items-stretch">
        @foreach($unit as $u)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col h-full">
                <div class="aspect-[4/3] w-full overflow-hidden bg-gray-100">
                    @if($u->foto_url)
                        <img src="{{ $u->foto_url }}" alt="{{ $u->nama_unit }}" class="w-full h-full object-cover object-center">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                    @endif
                </div>
                <div class="p-4 flex flex-col flex-1">
                    <h2 class="font-semibold text-[#1F2937] mb-1">{{ $u->nama_unit }}</h2>
                    <div class="flex items-center gap-1 text-sm text-gray-600 mb-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Kapasitas {{ $u->kapasitas }} orang</span>
                    </div>
                    <div class="mt-auto">
                        <div class="mb-3">
                            <p class="text-xs text-gray-500">Tarif sewa</p>
                            <p class="text-lg font-bold text-primary">Rp {{ number_format($u->tarif_per_hari, 0, ',', '.') }} <span class="text-sm font-normal text-gray-500">/ hari</span></p>
                        </div>
                        <div class="flex justify-end">
                            <a href="{{ url('/reservasi/create?units[]=' . $u->id) }}" class="bg-primary text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-primary-dark">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection