@extends('layouts.app')

@section('title', 'Detail Reservasi')

@section('content')
    <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-xl font-bold text-[#1F2937]">Detail Reservasi {{ $reservasi->kode_reservasi }}</h1>
            @php
                $badge = match($reservasi->status) {
                    'menunggu' => 'bg-orange-100 text-orange-700',
                    'dikonfirmasi' => 'bg-green-100 text-green-700',
                    'ditolak' => 'bg-red-100 text-red-700',
                    'selesai' => 'bg-slate-100 text-slate-600',
                    'dibatalkan' => 'bg-gray-100 text-gray-600',
                    default => 'bg-gray-100 text-gray-600',
                };
            @endphp
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium {{ $badge }}">
                @if($reservasi->status === 'menunggu')<span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>@endif
                {{ ucfirst($reservasi->status) }}
            </span>
        </div>

        <div class="grid sm:grid-cols-2 gap-3 text-sm mb-4">
            <div class="bg-[#F0F4FF] rounded-lg p-3"><span class="text-gray-500 text-xs">Tanggal Masuk</span><p class="font-medium">{{ $reservasi->tanggal_masuk->format('d M Y') }}</p></div>
            <div class="bg-[#F0F4FF] rounded-lg p-3"><span class="text-gray-500 text-xs">Tanggal Keluar</span><p class="font-medium">{{ $reservasi->tanggal_keluar->format('d M Y') }}</p></div>
            <div class="bg-[#F0F4FF] rounded-lg p-3"><span class="text-gray-500 text-xs">Jumlah Orang</span><p class="font-medium">{{ $reservasi->jumlah_orang }} orang</p></div>
            <div class="bg-[#F0F4FF] rounded-lg p-3"><span class="text-gray-500 text-xs">Keperluan</span><p class="font-medium capitalize">{{ $reservasi->keperluan }}</p></div>
        </div>

        <div class="bg-[#F0F4FF] rounded-lg p-3 mb-4">
            <span class="text-gray-500 text-xs">Total Biaya</span>
            <p class="text-xl font-bold text-primary">Rp {{ number_format($reservasi->total_biaya, 0, ',', '.') }}</p>
        </div>

        @if($reservasi->catatan)
            <div class="bg-gray-50 rounded-lg p-3 mb-4 text-sm">
                <span class="text-gray-500 text-xs">Catatan</span>
                <p>{{ $reservasi->catatan }}</p>
            </div>
        @endif

        <h2 class="font-semibold mb-2">Unit</h2>
        <ul class="space-y-2 mb-4">
            @foreach($reservasi->detailReservasi as $d)
                <li class="flex justify-between text-sm bg-gray-50 rounded-lg px-3 py-2">
                    <span>{{ $d->unit->nama_unit }}</span>
                    <span class="text-gray-600">Rp {{ number_format($d->tarif, 0, ',', '.') }} / hari x {{ $reservasi->durasi() }} hari = Rp {{ number_format($d->subtotal, 0, ',', '.') }}</span>
                </li>
            @endforeach
        </ul>

        @if($reservasi->status === 'menunggu')
            <form method="POST" action="{{ url('/reservasi/' . $reservasi->id . '/batal') }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">Batalkan Reservasi</button>
            </form>
        @endif
    </div>
@endsection