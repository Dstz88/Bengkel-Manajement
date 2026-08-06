<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'invoice_number',
        'total_price',
        'total_cost',
        'total_profit',
        'paid_amount',
        'change_amount',
        'transaction_date',
    ];

    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }
}
