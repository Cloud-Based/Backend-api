<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'title',
        'price',
        'description',
        'category',
        'images',

        'created_by',
        'created_by_id',

        'updated_by',
        'updated_by_id',
    ];

    protected $casts = [
        'images' => 'array',
        'price' => 'decimal:2',
        'created_by_id' => 'integer',
        'updated_by_id' => 'integer',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];
}