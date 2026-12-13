<?php

namespace App\Models;

use Database\Factories\CashierOpeningBalanceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashierOpeningBalance extends Model
{
    /** @use HasFactory<CashierOpeningBalanceFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'cashier_name',
        'business_date',
        'opening_balance',
    ];

    protected function casts(): array
    {
        return [
            'business_date' => 'date',
            'opening_balance' => 'integer',
        ];
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
