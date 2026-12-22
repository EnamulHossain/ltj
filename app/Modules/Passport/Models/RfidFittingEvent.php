<?php

namespace App\Modules\Passport\Models;

use App\Modules\Commerce\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RfidFittingEvent extends Model
{
    protected $fillable = ['product_id', 'store_code', 'event_type', 'occurred_at'];

    protected function casts(): array
    {
        return ['occurred_at' => 'datetime'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
