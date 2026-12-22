<?php

namespace App\Modules\Experience\Models;

use Illuminate\Database\Eloquent\Model;

class Outlet extends Model
{
    protected $fillable = [
        'code',
        'name',
        'country',
        'outlet_type',
        'launch_year',
        'has_humanity_wall',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'launch_year' => 'integer',
            'has_humanity_wall' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
