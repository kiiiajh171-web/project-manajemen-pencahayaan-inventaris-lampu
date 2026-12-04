<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentTransaction extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_SUCCESS = 'success';

    public const STATUS_FAILED = 'failed';

    public const STATUS_EXPIRED = 'expired';

    public const METHOD_TRANSFER = 'transfer';

    public const METHOD_EWALLET = 'ewallet';

    public const METHOD_QRIS = 'qris';

    public const METHOD_VA = 'va';

    public const METHOD_OTHER = 'other';

    protected $fillable = [
        'payment_number',
        'sale_id',
        'method',
        'provider',
        'gateway',
        'reference',
        'amount',
        'status',
        'checkout_url',
        'instructions',
        'metadata',
        'gateway_payload',
        'expires_at',
        'paid_at',
        'stock_released_at',
        'verified_by',
        'verified_at',
        'verification_note',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'metadata' => 'array',
            'gateway_payload' => 'array',
            'expires_at' => 'datetime',
            'paid_at' => 'datetime',
            'stock_released_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * @param  Builder<PaymentTransaction>  $query
     */
    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isSuccessful(): bool
    {
        return $this->status === self::STATUS_SUCCESS;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_SUCCESS => 'Berhasil',
            self::STATUS_FAILED => 'Gagal',
            self::STATUS_EXPIRED => 'Kedaluwarsa',
            default => 'Menunggu',
        };
    }

    public function methodLabel(): string
    {
        $methods = config('payments.methods', []);

        return $methods[$this->method]['label'] ?? ucfirst($this->method);
    }

    public function gatewayLabel(): string
    {
        return match ($this->gateway) {
            'midtrans' => 'Midtrans',
            'xendit' => 'Xendit',
            default => 'Verifikasi Manual',
        };
    }

    public static function generateNumber(): string
    {
        return 'PAY-'.now()->format('Ymd-His').'-'.strtoupper(str()->random(6));
    }
}
