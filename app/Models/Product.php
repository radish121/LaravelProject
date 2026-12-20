<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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

    public function stocks()
    {
        return $this->hasMany(ProductStock::class);
    }
}
