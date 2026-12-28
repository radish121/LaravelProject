<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'name',
        'short_desc',
        'description',
        'price',
        'image',
        'material',
        'category_id',
    ];

    // define relationship to category model (one product belongs to one category)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // sizes and their stock (product_stocks table)
    public function stocks()
    {
        return $this->hasMany(ProductStock::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // image column holds a path relative to storage/app/public (e.g. "products/mug.png"),
    // same as the catalogue page uses: asset('storage/' . $product->image)
    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return Str::startsWith($this->image, ['http://', 'https://'])
            ? $this->image
            : asset('storage/' . ltrim($this->image, '/'));
    }

    // true if this user has a completed order containing this product
    public function wasPurchasedBy(User $user, ?int $orderId = null): bool
    {
        return OrderItem::where('product_id', $this->id)
            ->whereHas('order', function ($query) use ($user, $orderId) {
                $query->where('user_id', $user->id)
                    ->where('status', 'completed');

                if ($orderId !== null) {
                    $query->where('id', $orderId);
                }
            })
            ->exists();
    }
    
}
