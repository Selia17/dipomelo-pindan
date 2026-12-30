<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class ReservasiController extends Controller
{
    public function index(Request $request)
    {
        $reservasi = Reservasi::with('user', 'detailReservasi.unit')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->tanggal_dari, fn ($q, $d) => $q->where('tanggal_masuk', '>=', $d))
            ->when($request->tanggal_sampai, fn ($q, $d) => $q->where('tanggal_masuk', '<=', $d))
            ->latest()
            ->get();

        return view('admin.reservasi.index', compact('reservasi'));
    }

    public function show(Reservasi $reservasi)
    {
        $reservasi->load('user', 'detailReservasi.unit');

        return view('admin.reservasi.show', compact('reservasi'));
    }

    public function updateStatus(Request $request, Reservasi $reservasi)
    {
        $data = $request->validate([
            'status' => ['required', 'in:dikonfirmasi,ditolak,selesai'],
            'catatan' => ['required_if:status,ditolak', 'nullable', 'string'],
        ], [
            'status.required' => 'Status wajib dipilih.',
            'catatan.required_if' => 'Alasan penolakan wajib diisi.',
        ]);

        if ($data['status'] === 'dikonfirmasi') {
            $unitIds = $reservasi->detailReservasi()->pluck('unit_id');
            $bentrok = Reservasi::where('id', '!=', $reservasi->id)
                ->whereIn('status', ['menunggu', 'dikonfirmasi'])
                ->where('tanggal_masuk', '<=', $reservasi->tanggal_keluar)
                ->where('tanggal_keluar', '>=', $reservasi->tanggal_masuk)
                ->whereHas('detailReservasi', fn ($q) => $q->whereIn('unit_id', $unitIds))
                ->exists();

            if ($bentrok) {
                return back()->with('error', 'Unit bentrok dengan reservasi lain.');
            }
        }

        $reservasi->update([
            'status' => $data['status'],
            'catatan' => $data['catatan'] ?? $reservasi->catatan,
        ]);

        return back()->with('success', 'Status reservasi diperbarui.');
    }
}