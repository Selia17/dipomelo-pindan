<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $table = 'reservasi';

    protected $fillable = [
        'kode_reservasi', 'user_id', 'tanggal_masuk', 'tanggal_keluar',
        'jumlah_orang', 'keperluan', 'total_biaya', 'status', 'catatan',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'tanggal_keluar' => 'date',
        'jumlah_orang' => 'integer',
        'total_biaya' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function detailReservasi()
    {
        return $this->hasMany(DetailReservasi::class);
    }

    public function unit()
    {
        return $this->belongsToMany(Unit::class, 'detail_reservasi', 'reservasi_id', 'unit_id')
            ->withPivot('tarif', 'subtotal')
            ->withTimestamps();
    }

    // Durasi menginap dalam hari (inklusif)
    public function durasi()
    {
        return $this->tanggal_masuk->diffInDays($this->tanggal_keluar) + 1;
    }
}