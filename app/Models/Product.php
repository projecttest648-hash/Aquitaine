<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    protected $fillable = [
        'name', 'sku', 'barcode', 'category_id',
        'unit_price', 'selling_price', 'cost_price', 'stock', 'reorder_point', 'archived', 'category_archived',
        'volume_amount', 'volume_unit', 'expires_at',
    ];

    protected $casts = [
        'archived' => 'boolean',
        'category_archived' => 'boolean',
        'volume_amount' => 'decimal:2',
        'expires_at' => 'datetime',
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

    public function scopeActive(Builder $query): void
    {
        $query->where('archived', false)
            ->where(function (Builder $query): void {
                $query->whereNull('expires_at')
                    ->orWhereDate('expires_at', '>=', today()->toDateString());
            });
    }

    public function scopeArchived(Builder $query): void
    {
        $query->where(function (Builder $query): void {
            $query->where('archived', true)
                ->orWhere(function (Builder $query): void {
                    $query->whereNotNull('expires_at')
                        ->whereDate('expires_at', '<', today()->toDateString());
                });
        });
    }

    public static function archiveExpired(): int
    {
        return DB::transaction(function (): int {
            $expiredProducts = static::query()
                ->where('archived', false)
                ->whereNotNull('expires_at')
                ->whereDate('expires_at', '<', today()->toDateString())
                ->lockForUpdate()
                ->get(['id', 'name', 'sku', 'stock', 'expires_at']);

            foreach ($expiredProducts as $product) {
                AuditLog::create([
                    'name' => 'System',
                    'role' => 'system',
                    'action' => 'Auto-archived expired product',
                    'details' => 'Product: '.$product->name.' · Product ID: '.$product->sku.' · Stock moved to archive: '.$product->stock.' · Expired: '.$product->expires_at->format('M d, Y'),
                ]);
            }

            return static::query()
                ->whereIn('id', $expiredProducts->pluck('id'))
                ->update(['archived' => true]);
        });
    }
}
