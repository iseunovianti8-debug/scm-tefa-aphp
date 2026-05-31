<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    use HasFactory;

    protected $connection = 'mysql';
    protected $table = 'categories';
    protected $guarded = [];

    public function unitTefa()
    {
        return $this->belongsTo(Unit_tefa::class, 'unit_tefa_id');
    }

    public function bahanBaku()
    {
        return $this->hasMany(BahanBaku::class, 'category_id');
    }

    public function produk()
    {
        return $this->hasMany(Products::class, 'category_id');
    }
}