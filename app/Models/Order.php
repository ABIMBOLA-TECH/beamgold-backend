<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'cart_items',
        'shipping_name',
        'shipping_phone',
        'shipping_address',
        'shipping_state',
        'payment_method',
        'status',
        'total', // Optional: include if you're calculating total
    ];

    protected $casts = [
        'cart_items' => 'array'
    ];

    /**
     * Relationship: Order has many OrderItems
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
