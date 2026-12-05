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
    // public function category() {}
}
