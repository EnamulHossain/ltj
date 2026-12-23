<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesRbacGuards;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleController extends Controller
{
    use HandlesRbacGuards;

    public function index(): View
    {
        $roles = Role::withCount(['users', 'permissions'])
            ->orderByDesc('is_system')
            ->orderBy('name')
            ->get();

        $permissionsByModule = $this->groupedPermissions();

        return view('admin.roles.index', compact('roles', 'permissionsByModule'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('roles', 'name')->where('guard_name', 'web')],
            'description' => ['nullable', 'string', 'max:255'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $requestedPermissions = array_values(array_unique($data['permissions'] ?? []));
        $this->ensureActorHoldsPermissions($request->user(), $requestedPermissions);

        $role = DB::transaction(function () use ($data, $requestedPermissions, $request): Role {
            $role = Role::create([
                'name' => trim($data['name']),
                'guard_name' => 'web',
                'description' => $data['description'] ?? null,
                'is_system' => false,
            ]);

            $role->syncPermissions($requestedPermissions);
            app(PermissionRegistrar::class)->forgetCachedPermissions();

            AuditLog::record(
                'role.created',
                $role,
                [
                    'new' => [
                        'name' => $role->name,
                        'description' => $role->description,
                        'permissions' => $requestedPermissions,
                    ],
                ],
                $request->user(),
                $request->ip(),
            );

            return $role;
        });

        return redirect()->route('admin.roles.edit', $role)->with('success', "Role [{$role->name}] created.");
    }

    public function edit(Role $role): View
    {
        $role->load('permissions:id,name');
        $permissionsByModule = $this->groupedPermissions();
        $assignedPermissions = $role->permissions->pluck('name')->all();

        $actor = auth()->user();
        $actorPermissions = $actor->hasRole('super_admin')
            ? Permission::where('guard_name', 'web')->pluck('name')->all()
            : $actor->getAllPermissions()->pluck('name')->all();

        return view('admin.roles.edit', compact('role', 'permissionsByModule', 'assignedPermissions', 'actorPermissions'));
    }

    public function update(Request $request, Role $role): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('roles', 'name')->where('guard_name', 'web')->ignore($role->id)],
            'description' => ['nullable', 'string', 'max:255'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $newName = trim($data['name']);
        if ((bool) $role->is_system && $newName !== $role->name) {
            return $this->denyWithFeedback($request, 'System role names cannot be changed.');
        }

        $oldPermissions = $role->permissions()->pluck('name')->values()->all();
        $requestedPermissions = array_values(array_unique($data['permissions'] ?? []));

        if ($role->name === 'super_admin') {
            $allPermissions = Permission::where('guard_name', 'web')->pluck('name')->all();
            if (count(array_diff($allPermissions, $requestedPermissions)) > 0) {
                return $this->denyWithFeedback($request, 'Super Admin must retain all permissions.');
            }
        }

        $newlyGranted = array_values(array_diff($requestedPermissions, $oldPermissions));
        $this->ensureActorHoldsPermissions($request->user(), $newlyGranted);

        $oldSnapshot = [
            'name' => $role->name,
            'description' => $role->description,
            'permissions' => $oldPermissions,
        ];

        DB::transaction(function () use ($role, $newName, $data, $requestedPermissions, $oldSnapshot, $request): void {
            $role->update([
                'name' => $newName,
                'description' => $data['description'] ?? null,
            ]);

            $role->syncPermissions($requestedPermissions);
            app(PermissionRegistrar::class)->forgetCachedPermissions();

            AuditLog::record(
                'role.updated',
                $role,
                [
                    'old' => $oldSnapshot,
                    'new' => [
                        'name' => $role->name,
                        'description' => $role->description,
                        'permissions' => $requestedPermissions,
                    ],
                ],
                $request->user(),
                $request->ip(),
            );
        });

        return redirect()->route('admin.roles.edit', $role)->with('success', "Role [{$role->name}] permissions updated.");
    }

    public function copy(Request $request, Role $role): RedirectResponse
    {
        $sourcePermissions = $role->permissions()->pluck('name')->values()->all();
        $this->ensureActorHoldsPermissions($request->user(), $sourcePermissions);

        $baseName = $role->name.'_copy';
        $copyName = $baseName;
        $counter = 2;
        while (Role::where('name', $copyName)->where('guard_name', 'web')->exists()) {
            $copyName = "{$baseName}_{$counter}";
            $counter++;
        }

        $copied = DB::transaction(function () use ($copyName, $role, $sourcePermissions, $request): Role {
            $copied = Role::create([
                'name' => $copyName,
                'guard_name' => 'web',
                'description' => $role->description ? "Copy of {$role->name}: {$role->description}" : "Copy of {$role->name}",
                'is_system' => false,
            ]);

            $copied->syncPermissions($sourcePermissions);
            app(PermissionRegistrar::class)->forgetCachedPermissions();

            AuditLog::record(
                'role.copied',
                $copied,
                [
                    'source_role' => $role->name,
                    'new' => [
                        'name' => $copied->name,
                        'permissions' => $sourcePermissions,
                    ],
                ],
                $request->user(),
                $request->ip(),
            );

            return $copied;
        });

        return redirect()->route('admin.roles.edit', $copied)->with('success', "Role copied as [{$copied->name}].");
    }

    public function destroy(Request $request, Role $role): RedirectResponse|JsonResponse
    {
        if ((bool) $role->is_system) {
            return $this->denyWithFeedback($request, 'System roles cannot be deleted.');
        }

        if ($role->users()->exists()) {
            return $this->denyWithFeedback($request, 'Unassign this role from all users before deleting it.');
        }

        $snapshot = [
            'name' => $role->name,
            'description' => $role->description,
            'permissions' => $role->permissions()->pluck('name')->values()->all(),
        ];

        DB::transaction(function () use ($role, $snapshot, $request): void {
            AuditLog::record('role.deleted', $role, ['old' => $snapshot], $request->user(), $request->ip());
            $role->delete();
            app(PermissionRegistrar::class)->forgetCachedPermissions();
        });

        return redirect()->route('admin.roles.index')->with('success', "Role [{$snapshot['name']}] deleted.");
    }

    /**
     * @return Collection<string, Collection<int, Permission>>
     */
    private function groupedPermissions()
    {
        return Permission::where('guard_name', 'web')
            ->orderBy('module')
            ->orderBy('name')
            ->get()
            ->groupBy(fn (Permission $permission): string => $permission->module ?: explode('.', $permission->name)[0]);
    }
}
