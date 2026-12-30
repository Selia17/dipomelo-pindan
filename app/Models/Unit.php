<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $table = 'unit';

    protected $fillable = [
        'kode_unit', 'nama_unit', 'jenis', 'kapasitas',
        'tarif_per_hari', 'deskripsi', 'foto', 'status',
    ];

    protected $casts = [
        'kapasitas' => 'integer',
        'tarif_per_hari' => 'decimal:2',
    ];

    protected function fotoUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (empty($this->foto)) {
                    return null;
                }
                if (str_starts_with($this->foto, 'images/')) {
                    return asset($this->foto);
                }
                return asset('storage/' . $this->foto);
            }
        );
    }

    public function detailReservasi()
    {
        return $this->hasMany(DetailReservasi::class);
    }

    // Unit yang tidak bentrok pada periode tanggal yang diberikan
    public function scopeTersediaPada($query, $tanggalMasuk, $tanggalKeluar)
    {
        return $query->whereDoesntHave('detailReservasi.reservasi', function ($q) use ($tanggalMasuk, $tanggalKeluar) {
            $q->whereIn('status', ['menunggu', 'dikonfirmasi'])
              ->where('tanggal_masuk', '<=', $tanggalKeluar)
              ->where('tanggal_keluar', '>=', $tanggalMasuk);
        });
    }
}