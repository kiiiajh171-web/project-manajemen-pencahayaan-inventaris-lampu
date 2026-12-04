<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockTransaction extends Model
{
    protected $fillable = [
        'lamp_id', 'user_id', 'type', 'quantity',
        'stock_before', 'stock_after', 'description', 'transaction_date',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'stock_before' => 'integer',
            'stock_after' => 'integer',
            'transaction_date' => 'datetime',
        ];
    }

    public function lamp(): BelongsTo
    {
        return $this->belongsTo(Lamp::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
