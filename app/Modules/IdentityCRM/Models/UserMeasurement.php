<?php

namespace App\Modules\IdentityCRM\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserMeasurement extends Model
{
    protected $fillable = [
        'user_id',
        'chest',
        'waist',
        'hips',
        'height',
        'fit_preference',
        'style_preferences',
    ];

    protected function casts(): array
    {
        return [
            'chest' => 'decimal:2',
            'waist' => 'decimal:2',
            'hips' => 'decimal:2',
            'height' => 'decimal:2',
            'style_preferences' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
