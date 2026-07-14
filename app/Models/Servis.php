<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servis extends Model
{
    protected $table = 'servis';

    protected $fillable = [
        'kendaraan_id',
        'mekanik_id',
        'tanggal_servis',
        'keluhan',
        'kerusakan',
        'status',
        'total_biaya',
    ];

    protected $casts = [
        'tanggal_servis' => 'date',
        'total_biaya' => 'decimal:2',
    ];

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class);
    }

    public function mekanik()
    {
        return $this->belongsTo(Mekanik::class);
    }

    public function detailServis()
    {
        return $this->hasMany(DetailServis::class);
    }

    public function detailSpareparts()
    {
        return $this->hasMany(DetailSparepart::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }

    public function totalJasa(): float
    {
        return (float) $this->detailServis->sum('biaya_jasa');
    }

    public function totalSparepart(): float
    {
        return (float) $this->detailSpareparts->sum('subtotal');
    }

    public function hitungTotal(): float
    {
        return $this->totalJasa() + $this->totalSparepart();
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            'menunggu' => 'secondary',
            'dikerjakan' => 'warning',
            'selesai' => 'info',
            'diambil' => 'success',
            default => 'secondary',
        };
    }
}
