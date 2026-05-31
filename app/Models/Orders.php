<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    protected $connection = 'mysql';
    protected $table = 'orders';
    protected $guarded = [];

    public function orderItems()
    {
        return $this->hasMany(Order_items::class, 'order_id', 'id');
    }

    public function unit_tefa()
    {
        return $this->belongsTo(Unit_tefa::class, 'unit_tefa_id', 'id');
    }

    public function payment()
    {
        return $this->hasOne(Payments::class, 'order_id', 'id');
    }

    public function pengiriman()
    {
        return $this->hasOne(Pengiriman::class, 'order_id', 'id');
    }
}
