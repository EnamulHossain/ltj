@extends('admin.layouts.app')

@section('title', 'Roles & Permissions')
@section('header', 'Roles & Permission Governance')

@section('content')
    <div x-data="{ openCreate: {{ $errors->any() ? 'true' : 'false' }} }" class="space-y-6" @keydown.escape.window="openCreate = false">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Manage staff roles and server-enforced module permissions. System roles cannot be deleted.
            </p>
            @can('roles.create')
                <button type="button" @click="openCreate = true"
                        class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white hover:bg-brand-600 transition cursor-pointer">
                    + New Role
                </button>
            @endcan
        </div>

        @can('roles.create')
            <div x-show="openCreate" x-cloak class="fixed inset-0 z-99999 flex items-start justify-center overflow-y-auto overscroll-contain p-4 sm:p-8">
                <div @click="openCreate = false" class="fixed inset-0 bg-gray-400/50 dark:bg-black/60 backdrop-blur-sm"></div>
                <section class="relative my-auto w-full max-w-3xl rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 shadow-2xl">
                    <header class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-800">
                        <h2 class="text-base font-semibold text-gray-800 dark:text-white/90">Create Staff Role</h2>
                        <button type="button" @click="openCreate = false" class="text-gray-500 dark:text-gray-400 hover:text-gray-800 hover:dark:text-white/90 cursor-pointer">✕</button>
                    </header>
                    <form method="POST" action="{{ route('admin.roles.store') }}" class="p-6 space-y-5">
                        @csrf
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Role Key / Name</label>
                                <input type="text" name="name" required value="{{ old('name') }}" placeholder="e.g. product_manager"
                                       class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Description</label>
                                <input type="text" name="description" value="{{ old('description') }}" placeholder="Scope summary"
                                       class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                            </div>
                        </div>

                        <div>
                            <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-3">Initial Permissions</div>
                            <div class="max-h-72 overflow-y-auto space-y-3 pr-1 custom-scrollbar">
                                @foreach ($permissionsByModule as $module => $permissions)
                                    <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-900 p-3">
                                        <div class="text-xs font-semibold uppercase tracking-wider text-brand-500 dark:text-brand-400 mb-2">{{ $module }}</div>
                                        <div class="grid sm:grid-cols-2 gap-2">
                                            @foreach ($permissions as $permission)
                                                @php
                                                    $canGrant = auth()->user()->hasRole('super_admin') || auth()->user()->hasPermissionTo($permission->name);
                                                @endphp
                                                <label class="flex items-start gap-2 text-xs {{ $canGrant ? 'text-gray-800 dark:text-white/90 cursor-pointer' : 'text-gray-400 dark:text-gray-500 cursor-not-allowed' }}">
                                                    <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                                           @disabled(! $canGrant)
                                                           @checked($permission->name === 'admin.access' || in_array($permission->name, old('permissions', []), true))
                                                           class="mt-0.5 rounded border-gray-300 dark:border-gray-700 bg-white dark:bg-white/3">
                                                    <span>
                                                        <span class="font-mono">{{ $permission->name }}</span>
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" @click="openCreate = false"
                                    class="px-4 py-2 rounded-xl border border-gray-300 dark:border-gray-700 text-xs text-gray-700 dark:text-gray-300 cursor-pointer">Cancel</button>
                            <button type="submit"
                                    class="px-5 py-2 rounded-xl bg-brand-500 text-white text-xs font-semibold uppercase cursor-pointer">Create Role</button>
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
                            <th class="px-5 py-3.5">Role</th>
                            <th class="px-5 py-3.5">Description</th>
                            <th class="px-5 py-3.5">Permissions</th>
                            <th class="px-5 py-3.5">Users</th>
                            <th class="px-5 py-3.5">Type</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @foreach ($roles as $role)
                            <tr class="hover:bg-gray-50 hover:dark:bg-white/3">
                                <td class="px-5 py-3.5 font-mono text-xs font-semibold text-brand-500 dark:text-brand-400">{{ $role->name }}</td>
                                <td class="px-5 py-3.5 text-gray-700 dark:text-gray-300 text-xs">{{ $role->description ?: '—' }}</td>
                                <td class="px-5 py-3.5 text-gray-700 dark:text-gray-300">{{ $role->permissions_count }}</td>
                                <td class="px-5 py-3.5 text-gray-700 dark:text-gray-300">{{ $role->users_count }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] uppercase {{ $role->is_system ? 'bg-warning-50 dark:bg-warning-500/15 text-warning-600 dark:text-orange-400' : 'bg-gray-100 dark:bg-white/5 text-gray-700 dark:text-gray-300' }}">
                                        {{ $role->is_system ? 'System' : 'Custom' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-3">
                                        @can('roles.view')
                                            <a href="{{ route('admin.roles.edit', $role) }}" class="text-xs text-brand-500 dark:text-brand-400 hover:underline">
                                                @can('roles.update') Edit Permissions @else View @endcan
                                            </a>
                                        @endcan
                                        @can('roles.create')
                                            <form method="POST" action="{{ route('admin.roles.copy', $role) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="text-xs text-blue-light-500 hover:underline cursor-pointer">Copy</button>
                                            </form>
                                        @endcan
                                        @can('roles.delete')
                                            @if (! $role->is_system)
                                                <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" class="inline"
                                                      data-confirm="Delete role {{ $role->name }}?">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-xs text-error-600 dark:text-error-500 hover:text-error-600 hover:dark:text-error-500 cursor-pointer">Delete</button>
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
    </div>
@endsection
