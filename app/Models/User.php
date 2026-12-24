<?php

namespace App\Models;

use App\Modules\Commerce\Models\Order;
use App\Modules\Creators\Models\CommunityDesign;
use App\Modules\Humanity\Models\HumanityImpact;
use App\Modules\IdentityCRM\Models\UserMeasurement;
use App\Modules\LoyaltyPoints\Models\WalletTransaction;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable([
    'name',
    'email',
    'password',
    'role',
    'status',
    'membership_tier',
    'points_balance',
    'anniversary_credit_balance',
    'phone',
    'country',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    /**
     * Default attribute values for newly instantiated users.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'role' => 'customer',
        'status' => 'active',
        'membership_tier' => 'citizen',
        'points_balance' => 0,
        'anniversary_credit_balance' => 0.00,
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'points_balance' => 'integer',
            'anniversary_credit_balance' => 'decimal:2',
        ];
    }

    public function measurement(): HasOne
    {
        return $this->hasOne(UserMeasurement::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function communityDesigns(): HasMany
    {
        return $this->hasMany(CommunityDesign::class);
    }

    public function walletTransactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function humanityImpacts(): HasMany
    {
        return $this->hasMany(HumanityImpact::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    public function isActive(): bool
    {
        return ($this->status ?? 'active') === 'active';
    }

    public function isAdminStaff(): bool
    {
        if (! $this->isActive()) {
            return false;
        }

        return $this->hasRole('super_admin') || $this->can('admin.access');
    }

    public function primaryRoleLabel(): string
    {
        $roleName = $this->getRoleNames()->first() ?? $this->role ?? 'customer';

        return ucwords(str_replace('_', ' ', (string) $roleName));
    }
}
