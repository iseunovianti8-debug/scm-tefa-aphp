<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit_tefa extends Model
{
    protected $connection = 'mysql';
    protected $table = 'unit_tefa';
    protected $guarded = [];

    public function getNamaAttribute(): string
    {
        return $this->nama_unit ?? '';
    }

    public function users()
    {
        return $this->hasMany(Users::class, 'unit_tefa_id', 'id');
    }

    public function bahan_baku()
    {
        return $this->hasMany(BahanBaku::class, 'unit_tefa_id', 'id');
    }

    public function products()
    {
        return $this->hasMany(Products::class, 'unit_tefa_id', 'id');
    }

    public function orders()
    {
        return $this->hasMany(Orders::class, 'unit_tefa_id', 'id');
    }

    public function laporan_keuangan()
    {
        return $this->hasMany(Laporan_keuangan::class, 'unit_tefa_id', 'id');
    }

    public function siswas()
    {
        return $this->hasMany(Siswa::class, 'unit_tefa_id', 'id');
    }
}