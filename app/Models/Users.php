<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Users extends Model
{
    use HasFactory;

    protected $connection = 'mysql';
    protected $table = 'users';
    protected $guarded = [];

    public function produksi()
    {
        return $this->hasMany(Produksi::class, 'created_by', 'id');
    }

    public function unit_tefa()
    {
        return $this->belongsTo(Unit_tefa::class, 'unit_tefa_id', 'id');
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'user_id', 'id');
    }
}
