<?php

namespace App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // define relationship to product model (one category can have many products)
    // why? to easily retrieve all products associated with a category
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
