<?php

namespace App\Modules\Commerce\Models;

use App\Models\User;
use App\Modules\Humanity\Models\HumanityImpact;
use App\Modules\Passport\Models\ProductPassport;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'order_type',
        'subtotal',
        'points_redeemed',
        'total_amount',
        'payment_status',
        'fulfillment_status',
        'humanity_contribution_id',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'points_redeemed' => 'integer',
            'total_amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function humanityImpact(): HasOne
    {
        return $this->hasOne(HumanityImpact::class);
    }

    public function passports(): HasMany
    {
        return $this->hasMany(ProductPassport::class);
    }
}
