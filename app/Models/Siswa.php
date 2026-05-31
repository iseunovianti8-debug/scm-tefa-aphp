<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $connection = 'mysql';
    protected $table = 'siswas';
    protected $guarded = [];

    public function unitTefa()
    {
        return $this->belongsTo(Unit_tefa::class, 'unit_tefa_id');
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class, 'siswa_id');
    }
}