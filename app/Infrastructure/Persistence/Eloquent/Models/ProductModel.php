<?php

namespace App\Infrastructure\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    
    protected $fillable = [
        'id',
        'name',
        'description',
        'price_amount',
        'price_currency',
        'stock',
        'created_at',
        'updated_at'
    ];

    public $incrementing = false;
    protected $keyType = 'string';
}
