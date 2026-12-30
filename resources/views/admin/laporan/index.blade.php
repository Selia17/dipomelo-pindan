@extends('layouts.admin')

@section('title', 'Laporan')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-[#1F2937]">Laporan Kunjungan dan Pendapatan</h1>
        <p class="text-sm text-gray-500 mt-1">Rekap reservasi selesai berdasarkan periode.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6 no-print">
        <form method="GET" action="{{ url('/admin/laporan') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal awal</label>
                <input type="date" name="tanggal_awal" value="{{ request('tanggal_awal') }}" class="rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal akhir</label>
                <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" class="rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5 text-sm">
            </div>
            <button type="submit" class="bg-primary text-white px-5 py-2.5 rounded-lg text-sm font-medium hover:bg-primary-dark">Tampilkan</button>
            <button type="button" onclick="window.print()" class="bg-gray-200 text-gray-700 px-5 py-2.5 rounded-lg text-sm font-medium hover:bg-gray-300">Cetak PDF</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#F0F4FF] text-xs uppercase text-gray-600">
                <tr>
                    <th class="px-5 py-3 text-left font-semibold">Kode</th>
                    <th class="px-5 py-3 text-left font-semibold">Tanggal</th>
                    <th class="px-5 py-3 text-left font-semibold">Unit</th>
                    <th class="px-5 py-3 text-left font-semibold">Jumlah Orang</th>
                    <th class="px-5 py-3 text-right font-semibold">Biaya</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservasi as $r)
                    <tr class="border-t border-gray-100">
                        <td class="px-5 py-3 font-medium text-primary">{{ $r->kode_reservasi }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $r->tanggal_masuk->format('d M Y') }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $r->detailReservasi->pluck('unit.nama_unit')->implode(', ') }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $r->jumlah_orang }} orang</td>
                        <td class="px-5 py-3 text-right font-medium">Rp {{ number_format($r->total_biaya, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-6 text-center text-gray-500">Belum ada data.</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="bg-[#F0F4FF]">
                    <td colspan="3" class="px-5 py-3 font-semibold text-[#1F2937]">TOTAL KUNJUNGAN: {{ $totalKunjungan }}</td>
                    <td colspan="2" class="px-5 py-3 text-right">
                        <span class="text-gray-600 text-xs">TOTAL PENDAPATAN</span>
                        <span class="ml-2 text-lg font-bold text-primary">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</span>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
@endsection