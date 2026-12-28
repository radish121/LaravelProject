<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['user_id', 'product_id', 'order_id', 'rating', 'comment'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // users.name is nullable (signup doesn't ask for it), and emails must stay private
    public function getReviewerNameAttribute(): string
    {
        return $this->user?->name ?: 'Customer';
    }
}
