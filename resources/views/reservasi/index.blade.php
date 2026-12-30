@extends('layouts.app')

@section('title', 'Riwayat Reservasi Saya')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-[#1F2937]">Riwayat Reservasi Saya</h1>
        <a href="{{ url('/reservasi/create') }}" class="bg-primary text-white px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-primary-dark">+ Reservasi Baru</a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#F0F4FF]">
                <tr class="text-xs uppercase text-gray-600">
                    <th class="px-4 py-3 text-left font-semibold">Kode</th>
                    <th class="px-4 py-3 text-left font-semibold">Tanggal (rentang)</th>
                    <th class="px-4 py-3 text-left font-semibold">Unit</th>
                    <th class="px-4 py-3 text-left font-semibold">Total</th>
                    <th class="px-4 py-3 text-left font-semibold">Status</th>
                    <th class="px-4 py-3 text-left font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservasi as $r)
                    @php
                        $badge = match($r->status) {
                            'menunggu' => 'bg-orange-100 text-orange-700',
                            'dikonfirmasi' => 'bg-green-100 text-green-700',
                            'ditolak' => 'bg-red-100 text-red-700',
                            'selesai' => 'bg-slate-100 text-slate-600',
                            'dibatalkan' => 'bg-gray-100 text-gray-600',
                            default => 'bg-gray-100 text-gray-600',
                        };
                        $units = $r->detailReservasi->map(fn($d) => $d->unit->nama_unit)->implode(', ');
                    @endphp
                    <tr class="border-t border-gray-100">
                        <td class="px-4 py-3 font-medium text-primary">{{ $r->kode_reservasi }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $r->tanggal_masuk->format('d M Y') }} - {{ $r->tanggal_keluar->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $units }}</td>
                        <td class="px-4 py-3 font-medium">Rp {{ number_format($r->total_biaya, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium {{ $badge }}">
                                @if($r->status === 'menunggu')<span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>@endif
                                {{ ucfirst($r->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            @if($r->status === 'menunggu')
                                <form method="POST" action="{{ url('/reservasi/' . $r->id . '/batal') }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-medium bg-gray-200 text-gray-700 hover:bg-gray-300">Batal</button>
                                </form>
                            @else
                                <a href="{{ url('/reservasi/' . $r->id) }}" class="px-3 py-1.5 rounded-lg text-xs font-medium bg-gray-200 text-gray-700 hover:bg-gray-300 inline-block">Detail</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada reservasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection