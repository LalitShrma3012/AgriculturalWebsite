<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public const CATEGORIES = [
        'Cereal & Millets',
        'Pulses (Legumes)',
        'Machines',
        'Fruit & Vegetables',
    ];

    protected $fillable = [
        'product_name',
        'price',
        'description',
        'product_image',
        'category',
    ];
}