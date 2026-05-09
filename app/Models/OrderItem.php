<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'thread_type',
        'shade_code',
        'qty_cones'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
