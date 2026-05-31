<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Distributions extends Model
{
    use HasFactory;
    protected $connection = 'mysql';
    protected $table = 'distributions';
    protected $guarded = [];

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id', 'id');
    }
}
