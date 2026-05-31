<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bahan_masuk extends Model
{
    protected $table = 'bahan_masuk';

    protected $fillable = [
        'bahan_baku_id', 'supplier_id', 'created_by',
        'qty', 'tanggal_masuk', 'harga_beli',
        'invoice_supplier', 'total', 'status', 'catatan',
    ];

    public function bahanBaku()
    {
        return $this->belongsTo(BahanBaku::class, 'bahan_baku_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Suppliers::class, 'supplier_id');
    }
}