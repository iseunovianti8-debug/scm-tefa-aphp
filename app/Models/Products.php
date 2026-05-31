<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    use HasFactory;

    protected $connection = 'mysql';
    protected $table = 'products';
    protected $guarded = [];

    public function unit_tefa()
    {
        return $this->belongsTo(Unit_tefa::class, 'unit_tefa_id', 'id');
    }

    public function cart()
    {
        return $this->hasMany(Cart::class, 'product_id', 'id');
    }

    public function order_items()
    {
        return $this->hasMany(Order_items::class, 'product_id', 'id');
    }

    public function categories()
    {
        return $this->belongsTo(Categories::class, 'category_id', 'id');
    }
}
