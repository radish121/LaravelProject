<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'product_id', 'product_name', 'size', 'quantity', 'price'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // can be null: order_items.product_id is nullOnDelete, so the product may have been removed
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
