<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Modules\IdentityCRM\Models\UserMeasurement;
use App\Modules\LoyaltyPoints\Models\WalletTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function edit(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('Profile', [
            'profile' => [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'country' => $user->country,
                'membership_tier' => $user->membership_tier,
                'points_balance' => $user->points_balance,
                'anniversary_credit_balance' => (float) $user->anniversary_credit_balance,
            ],
            'measurement' => $user->measurement,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'country' => ['nullable', 'string', 'max:100'],
            'chest' => ['nullable', 'numeric', 'min:40', 'max:200'],
            'waist' => ['nullable', 'numeric', 'min:40', 'max:200'],
            'hips' => ['nullable', 'numeric', 'min:40', 'max:200'],
            'height' => ['nullable', 'numeric', 'min:100', 'max:250'],
            'fit_preference' => ['nullable', 'in:slim,tailored,regular,relaxed,oversized'],
            'style_preferences' => ['nullable', 'array'],
        ]);

        DB::transaction(function () use ($user, $data, $request): void {
            $user->update([
                'name' => $data['name'],
                'phone' => $data['phone'] ?? null,
                'country' => $data['country'] ?? null,
            ]);

            UserMeasurement::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'chest' => $data['chest'] ?? null,
                    'waist' => $data['waist'] ?? null,
                    'hips' => $data['hips'] ?? null,
                    'height' => $data['height'] ?? null,
                    'fit_preference' => $data['fit_preference'] ?? 'regular',
                    'style_preferences' => $data['style_preferences'] ?? [],
                ]
            );

            // Strategic plan §8.1: Complete verified fashion profile -> 100 LTJ Points (one-time)
            $alreadyAwarded = WalletTransaction::where('user_id', $user->id)
                ->where('reason', 'Complete verified fashion profile')
                ->exists();

            if (! $alreadyAwarded && ! empty($data['country']) && ! empty($data['height'])) {
                WalletTransaction::create([
                    'user_id' => $user->id,
                    'wallet_type' => 'ltj_points',
                    'type' => 'credit',
                    'amount' => 100,
                    'reason' => 'Complete verified fashion profile',
                    'reference_type' => 'profile',
                    'reference_id' => $user->id,
                ]);
                $user->increment('points_balance', 100);
            }

            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'profile.updated',
                'auditable_type' => $user::class,
                'auditable_id' => $user->id,
                'ip_address' => $request->ip(),
            ]);
        });

        return back()->with('success', 'Profile and measurements saved.');
    }
}
