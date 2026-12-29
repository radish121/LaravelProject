<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STATUSES = ['pending', 'paid', 'shipped', 'completed'];

    protected $fillable = [
        'user_id',
        'status',
        'total',
        'shipping_name',
        'shipping_phone',
        'shipping_address',
        'shipping_fee',
        'payment_method',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}