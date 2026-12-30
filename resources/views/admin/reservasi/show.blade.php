@extends('layouts.admin')

@section('title', 'Detail Reservasi')

@section('content')
    @php
        $firstUnit = $reservasi->detailReservasi->first()?->unit;
        $unitsText = $reservasi->detailReservasi->map(fn($d) => $d->unit->nama_unit)->implode(', ');
        $badge = match($reservasi->status) {
            'menunggu' => 'bg-orange-100 text-orange-700',
            'dikonfirmasi' => 'bg-green-100 text-green-700',
            'ditolak' => 'bg-red-100 text-red-700',
            'selesai' => 'bg-slate-100 text-slate-600',
            'dibatalkan' => 'bg-gray-100 text-gray-600',
            default => 'bg-gray-100 text-gray-600',
        };
    @endphp

    <div class="mb-6">
        <nav class="text-sm text-gray-500 mb-2">
            <a href="{{ url('/admin/reservasi') }}" class="hover:text-primary">Reservasi</a>
            <span class="mx-1">></span>
            <span class="text-gray-700">Detail Reservasi</span>
        </nav>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <p class="text-xs font-semibold tracking-widest text-gray-500 uppercase">Kode Pengajuan</p>
                <h1 class="text-2xl font-bold text-[#1F2937]">Detail Reservasi {{ $reservasi->kode_reservasi }}</h1>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-medium {{ $badge }}">
                @if($reservasi->status === 'menunggu')<span class="w-2 h-2 rounded-full bg-orange-500"></span>@endif
                {{ ucfirst($reservasi->status) }}
            </span>
        </div>
    </div>

    <div class="rounded-2xl overflow-hidden mb-6 relative h-48 sm:h-56 bg-gray-200">
        @if($firstUnit && $firstUnit->foto_url)
            <img src="{{ $firstUnit->foto_url }}" alt="{{ $firstUnit->nama_unit }}" class="w-full h-full object-cover object-center">
        @else
            <div class="w-full h-full flex items-center justify-center text-gray-400">
                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
        @endif
        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-4">
            <p class="text-white font-semibold">{{ $firstUnit->nama_unit ?? '-' }}</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-[#F0F4FF] rounded-2xl p-6">
            <h2 class="text-lg font-semibold text-[#1F2937] mb-4">Informasi Pemesan & Sewa</h2>
            <div class="grid sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500 text-xs">Pemesan</p>
                    <p class="font-medium">{{ $reservasi->user->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-xs">No. HP/WhatsApp</p>
                    <p class="font-medium">{{ $reservasi->user->no_hp ?? '-' }}</p>
                </div>
                <div class="sm:col-span-2">
                    <p class="text-gray-500 text-xs">Unit yang dipesan</p>
                    <p class="font-medium">{{ $unitsText }}</p>
                </div>
                <div class="sm:col-span-2">
                    <p class="text-gray-500 text-xs">Jadwal menginap</p>
                    <p class="font-medium">
                        {{ $reservasi->tanggal_masuk->format('d M Y') }} - {{ $reservasi->tanggal_keluar->format('d M Y') }}
                        <span class="ml-2 inline-flex px-2 py-0.5 rounded-full text-xs bg-white text-gray-700">{{ $reservasi->durasi() }} hari</span>
                    </p>
                </div>
                <div>
                    <p class="text-gray-500 text-xs">Jumlah orang</p>
                    <p class="font-medium">{{ $reservasi->jumlah_orang }} orang</p>
                </div>
                <div>
                    <p class="text-gray-500 text-xs">Keperluan</p>
                    <p class="font-medium capitalize">{{ $reservasi->keperluan }}</p>
                </div>
                <div class="sm:col-span-2">
                    <p class="text-gray-500 text-xs">Total biaya</p>
                    <p class="text-2xl font-bold text-primary">Rp {{ number_format($reservasi->total_biaya, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-xs">Status</p>
                    <p class="font-medium">{{ ucfirst($reservasi->status) }}</p>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-semibold text-[#1F2937] mb-2">Catatan / alasan penolakan</h3>
                <p class="text-sm text-gray-600">{{ $reservasi->catatan ?: '-' }}</p>
            </div>

            @if($reservasi->status === 'menunggu')
                <div class="flex flex-col gap-2">
                    <form method="POST" action="{{ url('/admin/reservasi/' . $reservasi->id . '/status') }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="dikonfirmasi">
                        <button type="submit" class="w-full bg-primary text-white px-4 py-2.5 rounded-lg font-medium hover:bg-primary-dark">Setujui</button>
                    </form>
                    <form method="POST" action="{{ url('/admin/reservasi/' . $reservasi->id . '/status') }}" class="space-y-2">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="ditolak">
                        <input type="text" name="catatan" placeholder="Alasan penolakan" class="w-full rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5 text-sm" required>
                        <button type="submit" class="w-full bg-red-600 text-white px-4 py-2.5 rounded-lg font-medium hover:bg-red-700">Tolak</button>
                    </form>
                </div>
            @elseif($reservasi->status === 'dikonfirmasi')
                <form method="POST" action="{{ url('/admin/reservasi/' . $reservasi->id . '/status') }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="selesai">
                    <button type="submit" class="w-full bg-gray-700 text-white px-4 py-2.5 rounded-lg font-medium hover:bg-gray-800">Tandai Selesai</button>
                </form>
            @endif
        </div>
    </div>
@endsection