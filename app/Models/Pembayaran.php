<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [
        'servis_id',
        'user_id',
        'tanggal_bayar',
        'total_bayar',
        'uang_bayar',
        'kembalian',
    ];

    protected $casts = [
        'tanggal_bayar' => 'datetime',
        'total_bayar' => 'decimal:2',
        'uang_bayar' => 'decimal:2',
        'kembalian' => 'decimal:2',
    ];

    public function servis()
    {
        return $this->belongsTo(Servis::class);
    }

    public function kasir()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
