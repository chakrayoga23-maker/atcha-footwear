<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $guarded = [];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function productVariant()
    {
        return $this->belongsTo(ProductVariant::class);
    }

    // Accessor for total to be backward compatible with views
    public function getTotalAttribute()
    {
        return $this->unit_price * $this->quantity;
    }

    // Accessor for price
    public function getPriceAttribute()
    {
        return $this->unit_price;
    }
}
