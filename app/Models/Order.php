<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'customer_name', 'customer_phone', 'customer_email', 'customer_address',
        'items', 'total_amount', 'status', 'payment_method', 'online_payment_type', 'payment_details', 
        'razorpay_order_id', 'razorpay_payment_id', 'payment_status', 'notes'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    protected $casts = [
        'items' => 'array',
        'payment_details' => 'array',
        'total_amount' => 'decimal:2',
    ];
}
