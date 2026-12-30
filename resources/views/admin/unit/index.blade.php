@extends('layouts.admin')

@section('title', 'Data Unit')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-[#1F2937]">Data Unit</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola daftar akomodasi dan kapasitas unit Dipomelo Pindan.</p>
        </div>
        <a href="{{ url('/admin/unit/create') }}" class="bg-primary text-white px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-primary-dark inline-flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Unit
        </a>
    </div>

    <form method="GET" action="{{ url('/admin/unit') }}" class="mb-4">
        <div class="relative max-w-md">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/></svg>
            </span>
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama unit..." class="w-full rounded-lg bg-[#EEF3FF] border-0 pl-10 pr-4 py-2.5">
        </div>
    </form>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#F0F4FF] text-xs uppercase text-gray-600">
                <tr>
                    <th class="px-5 py-3 text-left font-semibold">Kode</th>
                    <th class="px-5 py-3 text-left font-semibold">Nama Unit</th>
                    <th class="px-5 py-3 text-left font-semibold">Jenis</th>
                    <th class="px-5 py-3 text-left font-semibold">Kapasitas</th>
                    <th class="px-5 py-3 text-left font-semibold">Tarif/Hari</th>
                    <th class="px-5 py-3 text-left font-semibold">Status</th>
                    <th class="px-5 py-3 text-left font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($unit as $u)
                    @php
                        $badge = $u->status === 'aktif' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600';
                    @endphp
                    <tr class="border-t border-gray-100">
                        <td class="px-5 py-3 text-gray-600">{{ $u->kode_unit }}</td>
                        <td class="px-5 py-3 font-semibold text-[#1F2937]">{{ $u->nama_unit }}</td>
                        <td class="px-5 py-3 capitalize text-gray-600">{{ $u->jenis }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $u->kapasitas }} orang</td>
                        <td class="px-5 py-3 font-semibold text-[#1F2937]">Rp {{ number_format($u->tarif_per_hari, 0, ',', '.') }}</td>
                        <td class="px-5 py-3">
                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $badge }}">{{ ucfirst($u->status) }}</span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ url('/admin/unit/' . $u->id . '/edit') }}" class="p-1.5 rounded-lg text-gray-600 hover:bg-gray-100" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form method="POST" action="{{ url('/admin/unit/' . $u->id) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-red-600 hover:bg-red-50" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-6 text-center text-gray-500">Belum ada unit.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection