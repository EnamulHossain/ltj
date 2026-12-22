<?php

namespace App\Modules\Commerce\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CollectionPipelineStage extends Model
{
    protected $fillable = [
        'collection_id',
        'stage_order',
        'stage_name',
        'target_day',
        'status',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'stage_order' => 'integer',
            'target_day' => 'integer',
            'completed_at' => 'datetime',
        ];
    }

    public function collection(): BelongsTo
    {
        return $this->belongsTo(Collection::class);
    }
}
