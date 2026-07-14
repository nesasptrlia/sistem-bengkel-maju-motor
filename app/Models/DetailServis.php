<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailServis extends Model
{
    protected $table = 'detail_servis';

    protected $fillable = [
        'servis_id',
        'pekerjaan',
        'biaya_jasa',
    ];

    protected $casts = [
        'biaya_jasa' => 'decimal:2',
    ];

    public function servis()
    {
        return $this->belongsTo(Servis::class);
    }
}
