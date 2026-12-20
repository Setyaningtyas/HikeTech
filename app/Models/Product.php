<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'produk';

    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'image',
    ];
}
