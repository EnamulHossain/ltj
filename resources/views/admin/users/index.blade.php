@extends('admin.layouts.app')

@section('title', 'Staff Access')
@section('header', 'Staff Users & Role Assignments')

@section('content')
    <div x-data="{ openCreate: {{ $errors->any() ? 'true' : 'false' }} }" class="space-y-6" @keydown.escape.window="openCreate = false">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Search name or email..."
                       class="rounded-xl bg-white dark:bg-white/3 border border-gray-300 dark:border-gray-700 px-3.5 py-2 text-xs text-gray-800 dark:text-white/90">
                <select name="filter" class="rounded-xl bg-white dark:bg-white/3 border border-gray-300 dark:border-gray-700 px-3 py-2 text-xs text-gray-800 dark:text-white/90">
                    <option value="all" @selected($filter === 'all')>All Accounts</option>
                    <option value="staff" @selected($filter === 'staff')>Staff Only</option>
                    <option value="inactive" @selected($filter === 'inactive')>Inactive Only</option>
                </select>
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-gray-100 dark:bg-white/5 text-xs text-gray-800 dark:text-white/90 cursor-pointer">Filter</button>
            </form>

            @can('users.create')
                <button type="button" @click="openCreate = true"
                        class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white hover:bg-brand-600 transition cursor-pointer">
                    + New Staff User
                </button>
            @endcan
        </div>

        @can('users.create')
            <div x-show="openCreate" x-cloak class="fixed inset-0 z-99999 flex items-start justify-center overflow-y-auto overscroll-contain p-4 sm:p-8">
                <div @click="openCreate = false" class="fixed inset-0 bg-gray-400/50 dark:bg-black/60 backdrop-blur-sm"></div>
                <section class="relative my-auto w-full max-w-xl rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 shadow-2xl">
                    <header class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-800">
                        <h2 class="text-base font-semibold text-gray-800 dark:text-white/90">Create Staff Account</h2>
                        <button type="button" @click="openCreate = false" class="text-gray-500 dark:text-gray-400 hover:text-gray-800 hover:dark:text-white/90 cursor-pointer">✕</button>
                    </header>
                    <form method="POST" action="{{ route('admin.users.store') }}" class="p-6 space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Full Name</label>
                            <input type="text" name="name" required value="{{ old('name') }}"
                                   class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Email</label>
                            <input type="email" name="email" required value="{{ old('email') }}"
                                   class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Temporary Password (min 8 chars)</label>
                            <input type="password" name="password" required minlength="8"
                                   class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 dark:text-gray-400 mb-2">Assign Roles</label>
                            <div class="grid sm:grid-cols-2 gap-2 max-h-48 overflow-y-auto rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-900 p-3">
                                @foreach ($roles as $role)
                                    @if ($role->name !== 'super_admin' || auth()->user()->hasRole('super_admin'))
                                        <label class="flex items-center gap-2 text-xs text-gray-800 dark:text-white/90 cursor-pointer">
                                            <input type="checkbox" name="roles[]" value="{{ $role->name }}"
                                                   @checked(in_array($role->name, old('roles', []), true))
                                                   class="rounded border-gray-300 dark:border-gray-700 bg-white dark:bg-white/3">
                                            <span class="font-mono">{{ $role->name }}</span>
                                        </label>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" @click="openCreate = false"
                                    class="px-4 py-2 rounded-xl border border-gray-300 dark:border-gray-700 text-xs text-gray-700 dark:text-gray-300 cursor-pointer">Cancel</button>
                            <button type="submit"
                                    class="px-5 py-2 rounded-xl bg-brand-500 text-white text-xs font-semibold uppercase cursor-pointer">Create Staff</button>
                        </div>
                    </form>
                </section>
            </div>
        @endcan

        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 dark:bg-white/3 text-xs uppercase text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-800">
                        <tr>
                            <th class="px-5 py-3.5">User</th>
                            <th class="px-5 py-3.5">Account Type</th>
                            <th class="px-5 py-3.5">Assigned Roles</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @foreach ($users as $user)
                            @php
                                $isSelf = $user->id === auth()->id();
                                $userRoleNames = $user->roles->pluck('name')->all();
                                $isStaff = collect($userRoleNames)->reject(fn ($r) => in_array($r, ['customer', 'creator'], true))->isNotEmpty();
                            @endphp
                            <tr class="hover:bg-gray-50 hover:dark:bg-white/3" x-data="{ editingRoles: false }">
                                <td class="px-5 py-3.5">
                                    <div class="font-medium text-gray-800 dark:text-white/90">
                                        {{ $user->name }}
                                        @if ($isSelf)
                                            <span class="ml-1 text-[10px] text-brand-500 dark:text-brand-400">(You)</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ $user->email }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] uppercase {{ $isStaff ? 'bg-brand-50 dark:bg-brand-500/15 text-brand-500 dark:text-brand-400' : 'bg-gray-100 dark:bg-white/5 text-gray-500 dark:text-gray-400' }}">
                                        {{ $isStaff ? 'Staff' : 'Member' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex flex-wrap gap-1.5">
                                        @forelse ($userRoleNames as $rName)
                                            <span class="px-2 py-0.5 rounded bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 font-mono text-[11px] text-gray-800 dark:text-white/90">{{ $rName }}</span>
                                        @empty
                                            <span class="text-xs text-gray-500 dark:text-gray-400">None</span>
                                        @endforelse
                                    </div>

                                    @can('users.assign_role')
                                        @if (! $isSelf)
                                            <div x-show="editingRoles" x-cloak class="mt-3 rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 p-3">
                                                <form method="POST" action="{{ route('admin.users.updateRoles', $user) }}" class="space-y-2.5">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="grid grid-cols-2 gap-1.5">
                                                        @foreach ($roles as $role)
                                                            @if ($role->name !== 'super_admin' || auth()->user()->hasRole('super_admin'))
                                                                <label class="flex items-center gap-1.5 text-xs text-gray-800 dark:text-white/90 cursor-pointer">
                                                                    <input type="checkbox" name="roles[]" value="{{ $role->name }}"
                                                                           @checked(in_array($role->name, $userRoleNames, true))
                                                                           class="rounded border-gray-300 dark:border-gray-700 bg-white dark:bg-white/3">
                                                                    <span class="font-mono">{{ $role->name }}</span>
                                                                </label>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                    <div class="flex gap-2">
                                                        <button type="submit" class="px-3 py-1 rounded-lg bg-brand-500 text-white text-xs font-semibold cursor-pointer">Save Roles</button>
                                                        <button type="button" @click="editingRoles = false" class="px-3 py-1 rounded-lg border border-gray-300 dark:border-gray-700 text-xs text-gray-700 dark:text-gray-300 cursor-pointer">Cancel</button>
                                                    </div>
                                                </form>
                                            </div>
                                        @endif
                                    @endcan
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] uppercase {{ $user->isActive() ? 'bg-success-50 dark:bg-success-500/15 text-success-600 dark:text-success-500' : 'bg-error-50 dark:bg-error-500/15 text-error-600 dark:text-error-500' }}">
                                        {{ $user->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        @can('users.assign_role')
                                            @if (! $isSelf)
                                                <button type="button" @click="editingRoles = ! editingRoles"
                                                        class="text-xs text-brand-500 dark:text-brand-400 hover:underline cursor-pointer">
                                                    Roles
                                                </button>
                                            @endif
                                        @endcan
                                        @can('users.update')
                                            @if (! $isSelf)
                                                <form method="POST" action="{{ route('admin.users.updateStatus', $user) }}" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="{{ $user->isActive() ? 'inactive' : 'active' }}">
                                                    <button type="submit"
                                                            class="px-2.5 py-1 rounded-lg text-xs cursor-pointer {{ $user->isActive() ? 'bg-error-50 dark:bg-error-500/15 text-error-600 dark:text-error-500 hover:bg-error-50 hover:dark:bg-error-500/15' : 'bg-success-50 dark:bg-success-500/15 text-success-600 dark:text-success-500 hover:bg-success-50 hover:dark:bg-success-500/15' }}">
                                                        {{ $user->isActive() ? 'Deactivate' : 'Activate' }}
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{ $users->links() }}
    </div>
@endsection
