<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bahan_keluar extends Model
{
    protected $table = 'bahan_keluar';

    protected $fillable = [
        'bahan_baku_id', 'qty', 'tanggal_keluar', 'keterangan',
    ];

    public function bahanBaku()
    {
        return $this->belongsTo(BahanBaku::class, 'bahan_baku_id');
    }
}