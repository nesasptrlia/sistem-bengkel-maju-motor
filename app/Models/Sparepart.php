<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sparepart extends Model
{
    protected $fillable = [
        'nama_sparepart',
        'stok',
        'harga',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'stok' => 'integer',
    ];

    public function detailSpareparts()
    {
        return $this->hasMany(DetailSparepart::class);
    }
}
