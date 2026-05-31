<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan_keuangan extends Model
{
    use HasFactory;

    protected $connection = 'mysql';
    protected $table = 'laporan_keuangan';
    protected $guarded = [];

    public function unit_tefa()
    {
        return $this->belongsTo(Unit_tefa::class, 'unit_tefa_id', 'id');
    }
}