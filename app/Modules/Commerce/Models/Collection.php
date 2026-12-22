<?php

namespace App\Modules\Commerce\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Collection extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'type',
        'launch_date',
        'is_early_bird_active',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'launch_date' => 'datetime',
            'is_early_bird_active' => 'boolean',
        ];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
