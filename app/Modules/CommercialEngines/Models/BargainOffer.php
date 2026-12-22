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
        'counter_price',
        'status',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'offered_price' => 'decimal:2',
            'counter_price' => 'decimal:2',
            'expires_at' => 'datetime',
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
}
