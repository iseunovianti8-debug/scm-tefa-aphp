<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payments extends Model
{
    use HasFactory;
    protected $connection = 'mysql';
    protected $table = 'payments';
    protected $guarded = [];

    public function order()
    {
        return $this->belongsTo(Orders::class, 'order_id', 'id');
    }
}
