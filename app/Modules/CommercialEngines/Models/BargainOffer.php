<?php

namespace App\Modules\CommercialEngines\Models;

use App\Models\User;
use App\Modules\Commerce\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BargainOffer extends Model
{
    protected $fillable = [
        'product_id',
        'user_id',
        'offered_price',
        'suggested_prices',
        'counter_price',
        'status',
        'attempts',
        'rejection_reason',
        'expires_at',
        'redeemed_at',
    ];

    protected function casts(): array
    {
        return [
            'offered_price' => 'decimal:2',
            'suggested_prices' => 'array',
            'counter_price' => 'decimal:2',
            'attempts' => 'integer',
            'expires_at' => 'datetime',
            'redeemed_at' => 'datetime',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function isRedeemable(): bool
    {
        return $this->status === 'accepted'
            && $this->redeemed_at === null
            && ! $this->isExpired();
    }

    public function effectivePrice(): float
    {
        if ($this->counter_price !== null && (float) $this->counter_price > 0) {
            return (float) $this->counter_price;
        }

        return (float) $this->offered_price;
    }
}
