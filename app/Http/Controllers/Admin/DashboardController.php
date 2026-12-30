<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use App\Models\Unit;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $awalBulan = Carbon::now()->startOfMonth();
        $akhirBulan = Carbon::now()->endOfMonth();

        $reservasiMenunggu = Reservasi::where('status', 'menunggu')->count();
        $kunjunganBulanIni = Reservasi::whereBetween('tanggal_masuk', [$awalBulan, $akhirBulan])->count();
        $pendapatanBulanIni = Reservasi::where('status', 'selesai')
            ->whereBetween('tanggal_masuk', [$awalBulan, $akhirBulan])
            ->sum('total_biaya');
        $unitAktif = Unit::where('status', 'aktif')->count();

        $reservasiTerbaru = Reservasi::with('user', 'detailReservasi.unit')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'reservasiMenunggu', 'kunjunganBulanIni', 'pendapatanBulanIni',
            'unitAktif', 'reservasiTerbaru'
        ));
    }
}