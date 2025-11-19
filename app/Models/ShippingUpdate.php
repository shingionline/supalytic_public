<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingUpdate extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_product_id',
        'shipping_status_id',
        'message',
    ];

    public function status()
    {
        return $this->hasOne(ShippingStatus::class, 'id', 'shipping_status_id');
    }

    public function order_product()
    {
        return $this->belongsTo(OrderProduct::class);
    }
}
