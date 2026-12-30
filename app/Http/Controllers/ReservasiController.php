<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReservasiRequest;
use App\Models\Reservasi;
use App\Models\Unit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReservasiController extends Controller
{
    public function index()
    {
        $reservasi = Reservasi::where('user_id', Auth::id())
            ->with('detailReservasi.unit')
            ->latest()
            ->get();

        return view('reservasi.index', compact('reservasi'));
    }

    public function create(\Illuminate\Http\Request $request)
    {
        $unit = Unit::where('status', 'aktif')->get();
        $selectedUnits = $request->input('units', []);
        if (! is_array($selectedUnits)) {
            $selectedUnits = [$selectedUnits];
        }

        return view('reservasi.create', compact('unit', 'selectedUnits'));
    }

    public function store(ReservasiRequest $request)
    {
        $masuk = $request->tanggal_masuk;
        $keluar = $request->tanggal_keluar;
        $durasi = \Carbon\Carbon::parse($masuk)->diffInDays(\Carbon\Carbon::parse($keluar)) + 1;

        DB::transaction(function () use ($request, $masuk, $keluar, $durasi) {
            $reservasi = Reservasi::create([
                'kode_reservasi' => 'RSV-0000',
                'user_id' => Auth::id(),
                'tanggal_masuk' => $masuk,
                'tanggal_keluar' => $keluar,
                'jumlah_orang' => $request->jumlah_orang,
                'keperluan' => $request->keperluan,
                'total_biaya' => 0,
                'status' => 'menunggu',
                'catatan' => $request->catatan,
            ]);

            $reservasi->update([
                'kode_reservasi' => 'RSV-' . str_pad($reservasi->id, 4, '0', STR_PAD_LEFT),
            ]);

            $total = 0;
            foreach ($request->units as $unitId) {
                $unit = Unit::findOrFail($unitId);
                $tarif = $unit->tarif_per_hari;
                $subtotal = $tarif * $durasi;
                $total += $subtotal;

                \App\Models\DetailReservasi::create([
                    'reservasi_id' => $reservasi->id,
                    'unit_id' => $unit->id,
                    'tarif' => $tarif,
                    'subtotal' => $subtotal,
                ]);
            }

            $reservasi->update(['total_biaya' => $total]);
        });

        return redirect('/reservasi')->with('success', 'Reservasi berhasil dibuat.');
    }

    public function show(Reservasi $reservasi)
    {
        $this->authorize('view', $reservasi);

        $reservasi->load('detailReservasi.unit', 'user');

        return view('reservasi.show', compact('reservasi'));
    }

    public function batal(Reservasi $reservasi)
    {
        $this->authorize('cancel', $reservasi);

        $reservasi->update(['status' => 'dibatalkan']);

        return redirect('/reservasi')->with('success', 'Reservasi dibatalkan.');
    }
}