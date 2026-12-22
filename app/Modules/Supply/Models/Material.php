<?php

namespace App\Modules\Supply\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = ['sku', 'name', 'category', 'stock_days_coverage', 'unit', 'quantity_on_hand'];

    protected function casts(): array
    {
        return ['stock_days_coverage' => 'integer', 'quantity_on_hand' => 'decimal:2'];
    }
}
