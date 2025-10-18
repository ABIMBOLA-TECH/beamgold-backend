<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'product_name',
        'qty',
        'price',
        'order_id' // Include this only if you're manually setting it
    ];

    /**
     * Relationship: Each OrderItem belongs to one Order.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
