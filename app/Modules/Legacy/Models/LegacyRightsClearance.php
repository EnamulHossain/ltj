<?php

namespace App\Modules\Legacy\Models;

use App\Modules\Commerce\Models\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LegacyRightsClearance extends Model
{
    protected $fillable = [
        'collection_id',
        'rights_holder',
        'reference_code',
        'status',
        'rights_cleared_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'rights_cleared_at' => 'datetime',
        ];
    }

    public function collection(): BelongsTo
    {
        return $this->belongsTo(Collection::class);
    }
}
