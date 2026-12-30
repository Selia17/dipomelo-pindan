<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UnitRequest;
use App\Models\Unit;
use Illuminate\Support\Facades\Storage;

class UnitController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $search = $request->get('search');
        $unit = Unit::when($search, function ($query, $search) {
            $query->where('nama_unit', 'like', '%' . $search . '%');
        })->orderBy('nama_unit')->get();

        return view('admin.unit.index', compact('unit', 'search'));
    }

    public function create()
    {
        return view('admin.unit.create');
    }

    public function store(UnitRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('unit', 'public');
        }

        Unit::create($data);

        return redirect('/admin/unit')->with('success', 'Unit berhasil ditambahkan.');
    }

    public function edit(Unit $unit)
    {
        return view('admin.unit.edit', compact('unit'));
    }

    public function update(UnitRequest $request, Unit $unit)
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            if ($unit->foto) {
                Storage::disk('public')->delete($unit->foto);
            }
            $data['foto'] = $request->file('foto')->store('unit', 'public');
        } else {
            unset($data['foto']);
        }

        $unit->update($data);

        return redirect('/admin/unit')->with('success', 'Unit berhasil diperbarui.');
    }

    public function destroy(Unit $unit)
    {
        if ($unit->detailReservasi()->exists()) {
            $unit->update(['status' => 'nonaktif']);

            return redirect('/admin/unit')->with('success', 'Unit sudah pernah dipesan, sehingga hanya dinonaktifkan.');
        }

        if ($unit->foto) {
            Storage::disk('public')->delete($unit->foto);
        }

        $unit->delete();

        return redirect('/admin/unit')->with('success', 'Unit berhasil dihapus.');
    }
}