<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'auditable_type',
        'auditable_id',
        'meta',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Record a structured audit log entry for administrative or RBAC changes.
     *
     * @param  array<string, mixed>  $meta
     */
    public static function record(
        string $action,
        ?Model $auditable = null,
        array $meta = [],
        ?User $actor = null,
        ?string $ipAddress = null,
    ): self {
        return self::create([
            'user_id' => $actor?->id ?? auth()->id(),
            'action' => $action,
            'auditable_type' => $auditable ? $auditable::class : null,
            'auditable_id' => $auditable?->getKey(),
            'meta' => $meta,
            'ip_address' => $ipAddress ?? request()?->ip(),
        ]);
    }
}
