<?php

namespace App\Http\Requests;

use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReservasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'units' => ['required', 'array', 'min:1'],
            'units.*' => ['integer', 'exists:unit,id'],
            'tanggal_masuk' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_keluar' => ['required', 'date', 'after_or_equal:tanggal_masuk'],
            'jumlah_orang' => ['required', 'integer', 'min:1'],
            'keperluan' => ['required', Rule::in(['menginap', 'camping', 'ibadah', 'pertemuan'])],
            'catatan' => ['nullable', 'string'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $units = $this->input('units', []);
            $masuk = $this->input('tanggal_masuk');
            $keluar = $this->input('tanggal_keluar');
            $jumlahOrang = (int) $this->input('jumlah_orang');

            if (empty($units) || ! $masuk || ! $keluar) {
                return;
            }

            // cek ketersediaan setiap unit
            $tersedia = Unit::tersediaPada($masuk, $keluar)->pluck('id')->toArray();
            foreach ($units as $unitId) {
                if (! in_array((int) $unitId, $tersedia, true)) {
                    $validator->errors()->add('units', 'Salah satu unit tidak tersedia pada periode tersebut.');
                    break;
                }
            }

            // cek total kapasitas
            $kapasitas = Unit::whereIn('id', $units)->sum('kapasitas');
            if ($jumlahOrang > $kapasitas) {
                $validator->errors()->add('jumlah_orang', 'Jumlah orang melebihi total kapasitas unit yang dipilih.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'units.required' => 'Pilih minimal satu unit.',
            'units.min' => 'Pilih minimal satu unit.',
            'units.*.exists' => 'Unit tidak ditemukan.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
            'tanggal_masuk.after_or_equal' => 'Tanggal masuk tidak boleh sebelum hari ini.',
            'tanggal_keluar.required' => 'Tanggal keluar wajib diisi.',
            'tanggal_keluar.after_or_equal' => 'Tanggal keluar harus sama atau setelah tanggal masuk.',
            'jumlah_orang.required' => 'Jumlah orang wajib diisi.',
            'jumlah_orang.min' => 'Jumlah orang minimal 1.',
            'keperluan.required' => 'Keperluan wajib dipilih.',
            'keperluan.in' => 'Keperluan tidak valid.',
        ];
    }
}