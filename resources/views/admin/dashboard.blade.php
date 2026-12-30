@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-[#1F2937]">Dashboard</h1>
        <p class="text-sm text-gray-500 mt-1">Ikhtisar aktivitas dan operasional reservasi terkini.</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-6">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-start justify-between">
            <div>
                <p class="text-xs text-gray-500 mb-1">Reservasi Menunggu</p>
                <p class="text-2xl font-bold text-[#1F2937]">{{ $reservasiMenunggu }}</p>
                <p class="text-xs text-gray-400 mt-1">Perlu tindak lanjut</p>
            </div>
            <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-start justify-between">
            <div>
                <p class="text-xs text-gray-500 mb-1">Kunjungan Bulan Ini</p>
                <p class="text-2xl font-bold text-[#1F2937]">{{ $kunjunganBulanIni }}</p>
                <p class="text-xs text-gray-400 mt-1">Tamu check-in</p>
            </div>
            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-start justify-between">
            <div>
                <p class="text-xs text-gray-500 mb-1">Pendapatan Bulan Ini</p>
                <p class="text-2xl font-bold text-primary">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-400 mt-1">Bulan ini</p>
            </div>
            <div class="w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-start justify-between">
            <div>
                <p class="text-xs text-gray-500 mb-1">Unit Aktif</p>
                <p class="text-2xl font-bold text-[#1F2937]">{{ $unitAktif }}</p>
                <p class="text-xs text-gray-400 mt-1">Siap dipesan</p>
            </div>
            <div class="w-10 h-10 rounded-full bg-teal-100 text-teal-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-x-auto">
        <div class="px-5 py-4 border-b border-gray-100 font-semibold text-[#1F2937]">Reservasi Terbaru</div>
        <table class="w-full text-sm">
            <thead class="bg-[#F0F4FF] text-xs uppercase text-gray-600">
                <tr>
                    <th class="px-5 py-3 text-left font-semibold">Kode</th>
                    <th class="px-5 py-3 text-left font-semibold">Pemesan</th>
                    <th class="px-5 py-3 text-left font-semibold">Unit</th>
                    <th class="px-5 py-3 text-left font-semibold">Tanggal</th>
                    <th class="px-5 py-3 text-left font-semibold">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservasiTerbaru as $r)
                    @php
                        $badge = match($r->status) {
                            'menunggu' => 'bg-orange-100 text-orange-700',
                            'dikonfirmasi' => 'bg-green-100 text-green-700',
                            'ditolak' => 'bg-red-100 text-red-700',
                            'selesai' => 'bg-slate-100 text-slate-600',
                            'dibatalkan' => 'bg-gray-100 text-gray-600',
                            default => 'bg-gray-100 text-gray-600',
                        };
                        $units = $r->detailReservasi?->map(fn($d) => $d->unit->nama_unit)->implode(', ') ?? '-';
                    @endphp
                    <tr class="border-t border-gray-100">
                        <td class="px-5 py-3"><a href="{{ url('/admin/reservasi/' . $r->id) }}" class="text-primary font-medium">{{ $r->kode_reservasi }}</a></td>
                        <td class="px-5 py-3">{{ $r->user->name ?? '-' }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $units }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $r->tanggal_masuk->format('d M Y') }}</td>
                        <td class="px-5 py-3">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium {{ $badge }}">
                                @if($r->status === 'menunggu')<span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>@endif
                                {{ ucfirst($r->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-6 text-center text-gray-500">Belum ada reservasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection