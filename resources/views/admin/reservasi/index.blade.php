@extends('layouts.admin')

@section('title', 'Reservasi')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-[#1F2937]">Reservasi</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola dan verifikasi pengajuan reservasi.</p>
    </div>

    <form method="GET" action="{{ url('/admin/reservasi') }}" class="mb-4 flex flex-wrap gap-2">
        <select name="status" class="rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5 text-sm">
            <option value="">Semua Status</option>
            @foreach(['menunggu','dikonfirmasi','ditolak','selesai','dibatalkan'] as $s)
                <option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}" class="rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5 text-sm">
        <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}" class="rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5 text-sm">
        <button type="submit" class="bg-primary text-white px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-primary-dark">Filter</button>
    </form>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#F0F4FF] text-xs uppercase text-gray-600">
                <tr>
                    <th class="px-5 py-3 text-left font-semibold">Kode</th>
                    <th class="px-5 py-3 text-left font-semibold">Pemesan</th>
                    <th class="px-5 py-3 text-left font-semibold">Tanggal Masuk</th>
                    <th class="px-5 py-3 text-left font-semibold">Tanggal Keluar</th>
                    <th class="px-5 py-3 text-left font-semibold">Status</th>
                    <th class="px-5 py-3 text-left font-semibold">Aksi</th>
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
                    @endphp
                    <tr class="border-t border-gray-100">
                        <td class="px-5 py-3 font-medium text-primary">{{ $r->kode_reservasi }}</td>
                        <td class="px-5 py-3">{{ $r->user->name ?? '-' }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $r->tanggal_masuk->format('d M Y') }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $r->tanggal_keluar->format('d M Y') }}</td>
                        <td class="px-5 py-3">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium {{ $badge }}">
                                @if($r->status === 'menunggu')<span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>@endif
                                {{ ucfirst($r->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-3">
                            <a href="{{ url('/admin/reservasi/' . $r->id) }}" class="px-3 py-1.5 rounded-lg text-xs font-medium bg-gray-200 text-gray-700 hover:bg-gray-300 inline-block">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-6 text-center text-gray-500">Belum ada reservasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection