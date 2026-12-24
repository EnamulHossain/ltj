<?php

namespace App\Modules\Commerce\Models;

use App\Models\User;
use App\Modules\CommercialEngines\Models\BargainOffer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $fillable = [
        'user_id',
        'session_id',
        'product_id',
        'bargain_offer_id',
        'quantity',
        'unit_price',
        'customization_snapshot',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'customization_snapshot' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function bargainOffer(): BelongsTo
    {
        return $this->belongsTo(BargainOffer::class);
    }
}
