<?php

namespace App\Modules\Humanity\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HumanityFundLedger extends Model
{
    protected $table = 'humanity_fund_ledger';

    protected $fillable = [
        'humanity_impact_id',
        'entry_type',
        'amount',
        'notes',
        'recorded_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'recorded_at' => 'datetime',
        ];
    }

    public function impact(): BelongsTo
    {
        return $this->belongsTo(HumanityImpact::class, 'humanity_impact_id');
    }
}
