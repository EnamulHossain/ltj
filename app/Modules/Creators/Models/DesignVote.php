<?php

namespace App\Modules\Creators\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DesignVote extends Model
{
    protected $fillable = ['community_design_id', 'user_id'];

    public function design(): BelongsTo
    {
        return $this->belongsTo(CommunityDesign::class, 'community_design_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
