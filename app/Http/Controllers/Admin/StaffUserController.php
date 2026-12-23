<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesRbacGuards;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class StaffUserController extends Controller
{
    use HandlesRbacGuards;

    public function index(Request $request): View
    {
        $filter = $request->query('filter', 'all');
        $search = trim((string) $request->query('q', ''));

        $users = User::with('roles:id,name,is_system')
            ->when($filter === 'staff', function ($query): void {
                $query->whereHas('roles', fn ($q) => $q->whereNotIn('name', ['customer', 'creator']));
            })
            ->when($filter === 'inactive', function ($query): void {
                $query->where('status', '!=', 'active');
            })
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $roles = Role::where('guard_name', 'web')
            ->orderByDesc('is_system')
            ->orderBy('name')
            ->get(['id', 'name', 'description', 'is_system']);

        return view('admin.users.index', compact('users', 'roles', 'filter', 'search'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['string', Rule::exists('roles', 'name')->where('guard_name', 'web')],
        ]);

        $roleNames = array_values(array_unique($data['roles']));
        $this->ensureActorCanAssignRoles($request->user(), $roleNames);

        $user = DB::transaction(function () use ($data, $roleNames, $request): User {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => $roleNames[0],
                'status' => 'active',
                'membership_tier' => 'citizen',
                'points_balance' => 0,
                'anniversary_credit_balance' => 0,
                'email_verified_at' => now(),
            ]);

            $user->syncRoles($roleNames);
            app(PermissionRegistrar::class)->forgetCachedPermissions();

            AuditLog::record(
                'staff.created',
                $user,
                [
                    'new' => [
                        'email' => $user->email,
                        'status' => $user->status,
                        'roles' => $roleNames,
                    ],
                ],
                $request->user(),
                $request->ip(),
            );

            return $user;
        });

        return redirect()->route('admin.users.index')->with('success', "Staff account [{$user->email}] created.");
    }

    public function updateRoles(Request $request, User $user): RedirectResponse|JsonResponse
    {
        if ($user->id === $request->user()->id) {
            abort(403, 'You cannot modify your own roles.');
        }

        if ($user->hasRole('super_admin') && ! $request->user()->hasRole('super_admin')) {
            abort(403, 'Only a Super Admin can modify a Super Admin account.');
        }

        $data = $request->validate([
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['string', Rule::exists('roles', 'name')->where('guard_name', 'web')],
        ]);

        $newRoles = array_values(array_unique($data['roles']));
        $this->ensureActorCanAssignRoles($request->user(), $newRoles);

        if ($user->hasRole('super_admin') && ! in_array('super_admin', $newRoles, true)) {
            if (! $this->hasAnotherActiveSuperAdmin($user)) {
                return $this->denyWithFeedback($request, 'Cannot remove the last active Super Admin.');
            }
        }

        $oldRoles = $user->getRoleNames()->values()->all();

        DB::transaction(function () use ($user, $oldRoles, $newRoles, $request): void {
            $user->syncRoles($newRoles);
            $user->update(['role' => $newRoles[0]]);
            app(PermissionRegistrar::class)->forgetCachedPermissions();

            AuditLog::record(
                'staff.roles_updated',
                $user,
                [
                    'old' => ['roles' => $oldRoles],
                    'new' => ['roles' => $newRoles],
                ],
                $request->user(),
                $request->ip(),
            );
        });

        return back()->with('success', "Roles updated for {$user->name}.");
    }

    public function updateStatus(Request $request, User $user): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:active,inactive'],
        ]);

        if ($user->id === $request->user()->id && $data['status'] !== 'active') {
            abort(403, 'You cannot deactivate your own account.');
        }

        if ($user->hasRole('super_admin') && ! $request->user()->hasRole('super_admin')) {
            abort(403, 'Only a Super Admin can modify a Super Admin account.');
        }

        if ($data['status'] !== 'active' && $user->hasRole('super_admin')) {
            if (! $this->hasAnotherActiveSuperAdmin($user)) {
                return $this->denyWithFeedback($request, 'Cannot deactivate the last active Super Admin.');
            }
        }

        $oldStatus = $user->status;

        DB::transaction(function () use ($user, $oldStatus, $data, $request): void {
            $user->update(['status' => $data['status']]);

            if ($data['status'] !== 'active') {
                DB::table('sessions')->where('user_id', $user->id)->delete();
            }

            AuditLog::record(
                'staff.status_updated',
                $user,
                [
                    'old' => ['status' => $oldStatus],
                    'new' => ['status' => $data['status']],
                ],
                $request->user(),
                $request->ip(),
            );
        });

        return back()->with('success', "{$user->name} marked as {$data['status']}.");
    }
}
