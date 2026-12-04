<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lamp extends Model
{
    protected $fillable = [
        'sku', 'name', 'brand', 'category_id', 'supplier_id', 'lamp_type',
        'watt', 'light_color', 'kelvin', 'purchase_price', 'selling_price',
        'stock', 'minimum_stock', 'unit', 'photo', 'description',
    ];

    protected function casts(): array
    {
        return [
            'watt' => 'integer',
            'kelvin' => 'integer',
            'purchase_price' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'stock' => 'integer',
            'minimum_stock' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function stockTransactions(): HasMany
    {
        return $this->hasMany(StockTransaction::class)->latest('transaction_date');
    }

    public function saleDetails(): HasMany
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->stock <= $this->minimum_stock;
    }

    public function getLightSpecificationAttribute(): string
    {
        return collect([$this->watt ? $this->watt.'W' : null, $this->kelvin ? $this->kelvin.'K' : null])
            ->filter()
            ->implode(' · ');
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereColumn('stock', '<=', 'minimum_stock');
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (! $search) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($search) {
            $q->where('sku', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%")
                ->orWhere('brand', 'like', "%{$search}%")
                ->orWhere('light_color', 'like', "%{$search}%");
        });
    }
}
