<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'receipt_no', 'user_id', 'cashier_name', 'payment_method',
        'payment_reference', 'subtotal', 'discount_type', 'discount_amount',
        'total', 'amount_tendered', 'change_given',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }
}
