<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

trait HandlesRbacGuards
{
    /**
     * Ensure non-super-admin actors only grant permissions they already hold.
     *
     * @param  array<int, string>  $permissionNames
     */
    protected function ensureActorHoldsPermissions(User $actor, array $permissionNames): void
    {
        if ($actor->hasRole('super_admin') || $permissionNames === []) {
            return;
        }

        foreach ($permissionNames as $permissionName) {
            if (! $actor->hasPermissionTo($permissionName)) {
                abort(403, "You cannot grant permission [{$permissionName}] because you do not hold it.");
            }
        }
    }

    /**
     * Ensure non-super-admin actors cannot assign super_admin or higher-privileged roles.
     *
     * @param  array<int, string>  $roleNames
     */
    protected function ensureActorCanAssignRoles(User $actor, array $roleNames): void
    {
        if ($actor->hasRole('super_admin')) {
            return;
        }

        if (in_array('super_admin', $roleNames, true)) {
            abort(403, 'Only a Super Admin can assign the super_admin role.');
        }

        $roles = Role::with('permissions:id,name')->whereIn('name', $roleNames)->get();
        foreach ($roles as $role) {
            $this->ensureActorHoldsPermissions($actor, $role->permissions->pluck('name')->all());
        }
    }

    protected function hasAnotherActiveSuperAdmin(User $excludedUser): bool
    {
        return User::role('super_admin')
            ->where('status', 'active')
            ->where('id', '!=', $excludedUser->id)
            ->exists();
    }

    protected function denyWithFeedback(Request $request, string $message, int $status = 422): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], $status);
        }

        return back()->with('error', $message);
    }
}
