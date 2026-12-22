<?php

namespace App\Modules\Humanity\Models;

use Illuminate\Database\Eloquent\Model;

class HumanityDonationRule extends Model
{
    protected $fillable = [
        'purchased_category',
        'donated_item_category',
        'estimated_cost_min',
        'estimated_cost_max',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'estimated_cost_min' => 'decimal:2',
            'estimated_cost_max' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}
