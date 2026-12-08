<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'sku', 'barcode', 'category_id',
        'unit_price', 'selling_price', 'cost_price', 'stock', 'reorder_point', 'archived',
    ];

    protected $casts = [
        'archived' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function status(): string
    {
        if ($this->stock <= 0) {
            return 'OUT';
        }
        if ($this->stock <= $this->reorder_point) {
            return 'LOW';
        }

        return 'IN STOCK';
    }

    public function scopeActive($query)
    {
        return $query->where('archived', false);
    }

    public function scopeArchived($query)
    {
        return $query->where('archived', true);
    }
}
