<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produksi extends Model
{
    use HasFactory;

    protected $connection = 'mysql';
    protected $table = 'produksi';
    protected $guarded = [];

    public function users()
    {
        return $this->belongsTo(Users::class, 'created_by', 'id');
    }

    public function produksi_detail()
    {
        return $this->hasMany(Produksi_detail::class, 'produksi_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id', 'id');
    }
}
