@extends('admin.layouts.app')

@section('title', 'Staff Access')
@section('header', 'Staff Users & Role Assignments')

@section('content')
    <div x-data="{ openCreate: {{ $errors->any() ? 'true' : 'false' }} }" class="space-y-6" @keydown.escape.window="openCreate = false">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Search name or email..."
                       class="rounded-xl bg-slate-900 border border-slate-700 px-3.5 py-2 text-xs text-white">
                <select name="filter" class="rounded-xl bg-slate-900 border border-slate-700 px-3 py-2 text-xs text-white">
                    <option value="all" @selected($filter === 'all')>All Accounts</option>
                    <option value="staff" @selected($filter === 'staff')>Staff Only</option>
                    <option value="inactive" @selected($filter === 'inactive')>Inactive Only</option>
                </select>
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-slate-800 text-xs text-white cursor-pointer">Filter</button>
            </form>

            @can('users.create')
                <button type="button" @click="openCreate = true"
                        class="rounded-xl bg-[#C8A96E] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-slate-950 hover:bg-[#d8bb84] transition cursor-pointer">
                    + New Staff User
                </button>
            @endcan
        </div>

        @can('users.create')
            <div x-show="openCreate" x-cloak class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto p-4 sm:p-8">
                <div @click="openCreate = false" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm"></div>
                <section class="relative my-auto w-full max-w-xl rounded-2xl border border-slate-800 bg-slate-900 shadow-2xl">
                    <header class="flex items-center justify-between px-6 py-4 border-b border-slate-800">
                        <h2 class="text-base font-semibold text-white">Create Staff Account</h2>
                        <button type="button" @click="openCreate = false" class="text-slate-400 hover:text-white cursor-pointer">✕</button>
                    </header>
                    <form method="POST" action="{{ route('admin.users.store') }}" class="p-6 space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Full Name</label>
                            <input type="text" name="name" required value="{{ old('name') }}"
                                   class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Email</label>
                            <input type="email" name="email" required value="{{ old('email') }}"
                                   class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Temporary Password (min 8 chars)</label>
                            <input type="password" name="password" required minlength="8"
                                   class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-2">Assign Roles</label>
                            <div class="grid sm:grid-cols-2 gap-2 max-h-48 overflow-y-auto rounded-xl border border-slate-800 bg-slate-950 p-3">
                                @foreach ($roles as $role)
                                    @if ($role->name !== 'super_admin' || auth()->user()->hasRole('super_admin'))
                                        <label class="flex items-center gap-2 text-xs text-slate-200 cursor-pointer">
                                            <input type="checkbox" name="roles[]" value="{{ $role->name }}"
                                                   @checked(in_array($role->name, old('roles', []), true))
                                                   class="rounded border-slate-600 bg-slate-900">
                                            <span class="font-mono">{{ $role->name }}</span>
                                        </label>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" @click="openCreate = false"
                                    class="px-4 py-2 rounded-xl border border-slate-700 text-xs text-slate-300 cursor-pointer">Cancel</button>
                            <button type="submit"
                                    class="px-5 py-2 rounded-xl bg-[#C8A96E] text-slate-950 text-xs font-semibold uppercase cursor-pointer">Create Staff</button>
                        </div>
                    </form>
                </section>
            </div>
        @endcan

        <div class="rounded-2xl border border-slate-800 bg-slate-900 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-950/60 text-xs uppercase text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="px-5 py-3.5">User</th>
                            <th class="px-5 py-3.5">Account Type</th>
                            <th class="px-5 py-3.5">Assigned Roles</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach ($users as $user)
                            @php
                                $isSelf = $user->id === auth()->id();
                                $userRoleNames = $user->roles->pluck('name')->all();
                                $isStaff = collect($userRoleNames)->reject(fn ($r) => in_array($r, ['customer', 'creator'], true))->isNotEmpty();
                            @endphp
                            <tr class="hover:bg-slate-800/40" x-data="{ editingRoles: false }">
                                <td class="px-5 py-3.5">
                                    <div class="font-medium text-white">
                                        {{ $user->name }}
                                        @if ($isSelf)
                                            <span class="ml-1 text-[10px] text-[#C8A96E]">(You)</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-slate-400">{{ $user->email }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] uppercase {{ $isStaff ? 'bg-[#C8A96E]/20 text-[#C8A96E]' : 'bg-slate-800 text-slate-400' }}">
                                        {{ $isStaff ? 'Staff' : 'Member' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex flex-wrap gap-1.5">
                                        @forelse ($userRoleNames as $rName)
                                            <span class="px-2 py-0.5 rounded bg-slate-950 border border-slate-700 font-mono text-[11px] text-slate-200">{{ $rName }}</span>
                                        @empty
                                            <span class="text-xs text-slate-500">None</span>
                                        @endforelse
                                    </div>

                                    @can('users.assign_role')
                                        @if (! $isSelf)
                                            <div x-show="editingRoles" x-cloak class="mt-3 rounded-xl border border-slate-700 bg-slate-950 p-3">
                                                <form method="POST" action="{{ route('admin.users.updateRoles', $user) }}" class="space-y-2.5">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="grid grid-cols-2 gap-1.5">
                                                        @foreach ($roles as $role)
                                                            @if ($role->name !== 'super_admin' || auth()->user()->hasRole('super_admin'))
                                                                <label class="flex items-center gap-1.5 text-xs text-slate-200 cursor-pointer">
                                                                    <input type="checkbox" name="roles[]" value="{{ $role->name }}"
                                                                           @checked(in_array($role->name, $userRoleNames, true))
                                                                           class="rounded border-slate-600 bg-slate-900">
                                                                    <span class="font-mono">{{ $role->name }}</span>
                                                                </label>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                    <div class="flex gap-2">
                                                        <button type="submit" class="px-3 py-1 rounded-lg bg-[#C8A96E] text-slate-950 text-xs font-semibold cursor-pointer">Save Roles</button>
                                                        <button type="button" @click="editingRoles = false" class="px-3 py-1 rounded-lg border border-slate-700 text-xs text-slate-300 cursor-pointer">Cancel</button>
                                                    </div>
                                                </form>
                                            </div>
                                        @endif
                                    @endcan
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] uppercase {{ $user->isActive() ? 'bg-emerald-500/15 text-emerald-300' : 'bg-rose-500/15 text-rose-300' }}">
                                        {{ $user->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        @can('users.assign_role')
                                            @if (! $isSelf)
                                                <button type="button" @click="editingRoles = ! editingRoles"
                                                        class="text-xs text-[#C8A96E] hover:underline cursor-pointer">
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
                                                            class="px-2.5 py-1 rounded-lg text-xs cursor-pointer {{ $user->isActive() ? 'bg-rose-500/15 text-rose-300 hover:bg-rose-500/25' : 'bg-emerald-500/15 text-emerald-300 hover:bg-emerald-500/25' }}">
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
