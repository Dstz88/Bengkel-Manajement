<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockLog extends Model
{
    protected $fillable = [
        'product_id',
        'product_name',
        'qty',
        'type',
        'description',
        'stock_before',
        'stock_after',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
