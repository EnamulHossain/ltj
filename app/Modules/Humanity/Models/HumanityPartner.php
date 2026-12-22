<?php

namespace App\Modules\Humanity\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HumanityPartner extends Model
{
    protected $fillable = ['territory_id', 'name', 'partner_type', 'is_verified'];

    protected function casts(): array
    {
        return ['is_verified' => 'boolean'];
    }

    public function territory(): BelongsTo
    {
        return $this->belongsTo(HumanityTerritory::class, 'territory_id');
    }
}
