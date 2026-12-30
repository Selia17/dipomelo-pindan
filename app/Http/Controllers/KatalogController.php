<?php

namespace App\Http\Controllers;

use App\Models\Unit;

class KatalogController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $masuk = $request->get('tanggal_masuk');
        $keluar = $request->get('tanggal_keluar');
        $jenis = $request->get('jenis');

        $query = Unit::where('status', 'aktif');

        if ($masuk && $keluar) {
            $query->tersediaPada($masuk, $keluar);
        }

        if ($jenis) {
            $query->where('jenis', $jenis);
        }

        $unit = $query->get()->sortBy(function ($u) {
            $kode = $u->kode_unit;

            $prioritas = [
                'CMP-001' => 1,
                'TNG-001' => 2,
                'TNG-002' => 3,
            ];

            if (isset($prioritas[$kode])) {
                return $prioritas[$kode];
            }

            if (str_starts_with($kode, 'ALG-')) {
                return 10 + (int) substr($kode, 4);
            }

            if (str_starts_with($kode, 'VLL-')) {
                return 20 + (int) substr($kode, 4);
            }

            if ($kode === 'MNS-001') {
                return 30;
            }

            return 99;
        })->values();

        return view('unit.index', compact('unit', 'masuk', 'keluar', 'jenis'));
    }

    public function show(Unit $unit)
    {
        if ($unit->status !== 'aktif') {
            abort(404);
        }

        return view('unit.show', compact('unit'));
    }
}