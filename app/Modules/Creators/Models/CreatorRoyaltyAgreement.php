<?php

namespace App\Modules\Creators\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CreatorRoyaltyAgreement extends Model
{
    protected $fillable = [
        'user_id',
        'community_design_id',
        'royalty_rate',
        'contract_ref',
        'status',
    ];

    protected function casts(): array
    {
        return ['royalty_rate' => 'decimal:2'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function design(): BelongsTo
    {
        return $this->belongsTo(CommunityDesign::class, 'community_design_id');
    }
}
