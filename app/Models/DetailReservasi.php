<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailReservasi extends Model
{
    protected $table = 'detail_reservasi';

    protected $fillable = ['reservasi_id', 'unit_id', 'tarif', 'subtotal'];

    protected $casts = [
        'tarif' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}