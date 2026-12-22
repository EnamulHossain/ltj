<?php

namespace App\Modules\Creators\Models;

use App\Models\User;
use App\Modules\Commerce\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommunityDesign extends Model
{
    protected $fillable = [
        'design_code',
        'user_id',
        'base_product_id',
        'title',
        'customization_payload',
        'preview_image',
        'status',
        'votes_count',
        'studio_notes',
    ];

    protected function casts(): array
    {
        return [
            'customization_payload' => 'array',
            'votes_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function baseProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'base_product_id');
    }
}
