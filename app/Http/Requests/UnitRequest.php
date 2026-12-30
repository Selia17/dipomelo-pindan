<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $unitId = $this->route('unit')?->id;

        return [
            'kode_unit' => [
                'required', 'string', 'max:20',
                Rule::unique('unit', 'kode_unit')->ignore($unitId),
            ],
            'nama_unit' => ['required', 'string', 'max:100'],
            'jenis' => ['required', Rule::in(['tongkonan', 'alang', 'camping', 'villa'])],
            'kapasitas' => ['required', 'integer', 'min:1'],
            'tarif_per_hari' => ['required', 'numeric', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'max:2048'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_unit.required' => 'Kode unit wajib diisi.',
            'kode_unit.unique' => 'Kode unit sudah digunakan.',
            'nama_unit.required' => 'Nama unit wajib diisi.',
            'jenis.required' => 'Jenis unit wajib dipilih.',
            'jenis.in' => 'Jenis unit tidak valid.',
            'kapasitas.required' => 'Kapasitas wajib diisi.',
            'kapasitas.integer' => 'Kapasitas harus berupa angka.',
            'kapasitas.min' => 'Kapasitas minimal 1.',
            'tarif_per_hari.required' => 'Tarif per hari wajib diisi.',
            'tarif_per_hari.numeric' => 'Tarif harus berupa angka.',
            'tarif_per_hari.min' => 'Tarif tidak boleh negatif.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
            'status.required' => 'Status wajib dipilih.',
        ];
    }
}