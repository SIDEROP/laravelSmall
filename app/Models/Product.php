<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        "product_name",
        'price',
        'description',
        "stock"
    ];

    function orders (): HasMany {
        return $this->HasMany(order::class);
    }

}
