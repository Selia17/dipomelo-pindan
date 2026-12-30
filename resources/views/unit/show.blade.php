@extends('layouts.app')

@section('title', 'Detail Unit')

@section('content')
    <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="aspect-[16/9] w-full overflow-hidden bg-gray-100">
            @if($unit->foto_url)
                <img src="{{ $unit->foto_url }}" alt="{{ $unit->nama_unit }}" class="w-full h-full object-cover object-center">
            @else
                <div class="w-full h-full flex items-center justify-center text-gray-400">
                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            @endif
        </div>
        <div class="p-6">
            <h1 class="text-2xl font-bold text-[#1F2937] mb-2">{{ $unit->nama_unit }}</h1>
            <p class="text-sm text-gray-600 mb-4">{{ $unit->deskripsi }}</p>
            <div class="grid sm:grid-cols-2 gap-3 text-sm">
                <div class="bg-[#F0F4FF] rounded-lg p-3"><span class="text-gray-500">Kode</span><p class="font-medium">{{ $unit->kode_unit }}</p></div>
                <div class="bg-[#F0F4FF] rounded-lg p-3"><span class="text-gray-500">Jenis</span><p class="font-medium capitalize">{{ $unit->jenis }}</p></div>
                <div class="bg-[#F0F4FF] rounded-lg p-3"><span class="text-gray-500">Kapasitas</span><p class="font-medium">{{ $unit->kapasitas }} orang</p></div>
                <div class="bg-[#F0F4FF] rounded-lg p-3"><span class="text-gray-500">Tarif</span><p class="font-medium text-primary">Rp {{ number_format($unit->tarif_per_hari, 0, ',', '.') }} / hari</p></div>
            </div>
            <a href="{{ url('/unit') }}" class="inline-block mt-6 text-primary text-sm font-medium">Kembali ke katalog</a>
        </div>
    </div>
@endsection