<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $reservasi = $this->query($request)->get();

        $totalKunjungan = $reservasi->count();
        $totalPendapatan = $reservasi->sum('total_biaya');

        return view('admin.laporan.index', compact('reservasi', 'totalKunjungan', 'totalPendapatan'));
    }

    public function cetak(Request $request)
    {
        $reservasi = $this->query($request)->get();

        $totalKunjungan = $reservasi->count();
        $totalPendapatan = $reservasi->sum('total_biaya');

        return view('admin.laporan.cetak', compact('reservasi', 'totalKunjungan', 'totalPendapatan'));
    }

    private function query(Request $request)
    {
        return Reservasi::with('user', 'detailReservasi.unit')
            ->where('status', 'selesai')
            ->when($request->tanggal_awal, fn ($q, $d) => $q->where('tanggal_masuk', '>=', $d))
            ->when($request->tanggal_akhir, fn ($q, $d) => $q->where('tanggal_masuk', '<=', $d))
            ->orderBy('tanggal_masuk');
    }
}