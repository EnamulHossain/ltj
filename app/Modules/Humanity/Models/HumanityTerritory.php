<?php

namespace App\Modules\Humanity\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HumanityTerritory extends Model
{
    protected $fillable = ['name', 'region', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function partners(): HasMany
    {
        return $this->hasMany(HumanityPartner::class, 'territory_id');
    }
}
