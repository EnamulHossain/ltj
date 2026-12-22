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

    public function isAdminStaff(): bool
    {
        $adminRoles = [
            'super_admin',
            'design_studio',
            'merchandiser',
            'manufacturer_tailor',
            'humanity_manager',
            'finance',
        ];

        return in_array($this->role, $adminRoles, true) || $this->hasAnyRole($adminRoles);
    }
}
