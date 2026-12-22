<?php

namespace App\Modules\Passport\Models;

use App\Models\User;
use App\Modules\Commerce\Models\Order;
use App\Modules\Commerce\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductPassport extends Model
{
    protected $fillable = [
        'product_id',
        'order_id',
        'rfid_uid',
        'nfc_token',
        'qr_code',
        'origin_country',
        'designer_id',
        'is_authentic',
    ];

    protected function casts(): array
    {
        return [
            'is_authentic' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function designer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'designer_id');
    }
}
