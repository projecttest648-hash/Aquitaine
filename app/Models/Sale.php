<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'receipt_no', 'user_id', 'cashier_name', 'payment_method',
        'payment_reference', 'subtotal', 'discount_type', 'discount_amount',
        'total', 'amount_tendered', 'change_given', 'voided_at', 'voided_by',
        'voided_by_name', 'void_reason',
    ];

    protected function casts(): array
    {
        return ['voided_at' => 'datetime'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }
}
