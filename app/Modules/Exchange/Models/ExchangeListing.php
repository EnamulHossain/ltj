<?php

namespace App\Modules\Exchange\Models;

use App\Models\User;
use App\Modules\Commerce\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExchangeListing extends Model
{
    protected $fillable = [
        'seller_id',
        'product_id',
        'listing_type',
        'asking_price',
        'condition_grade',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'asking_price' => 'decimal:2',
        ];
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
