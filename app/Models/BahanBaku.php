<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BahanBaku extends Model
{
    use HasFactory;
    protected $connection = 'mysql';
    protected $table = 'bahan_baku';
    protected $guarded = [];

    public function unit_tefa()
    {
        return $this->belongsTo(Unit_tefa::class, 'unit_tefa_id', 'id');
    }

    public function bahan_masuk()
    {
        return $this->hasMany(Bahan_masuk::class, 'bahan_baku_id', 'id');
    }

    public function suppliers()
    {
        return $this->belongsTo(Suppliers::class, 'supplier_id', 'id');
    }

    public function categories()
    {
        return $this->belongsTo(Categories::class, 'category_id', 'id');
    }

    public function bahanKeluar()
    {
        return $this->hasMany(Bahan_keluar::class, 'bahan_baku_id', 'id');
    }
}
