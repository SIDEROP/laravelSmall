<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        "user_id",
        'product_id',
        'total_price',
        "quantity",
        "status"
    ];
    function user ():BelongsTo {
        return $this->belongsTo(User::class);
    }

    function product ():BelongsTo {
        return $this->belongsTo(Product::class);
    }
}
