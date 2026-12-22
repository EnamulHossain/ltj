<?php

namespace App\Modules\Supply\Models;

use Illuminate\Database\Eloquent\Model;

class Factory extends Model
{
    protected $fillable = ['name', 'country', 'specialty', 'target_allocation_pct', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'target_allocation_pct' => 'integer'];
    }
}
