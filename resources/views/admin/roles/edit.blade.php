@extends('admin.layouts.app')

@section('title', 'Edit Role')
@section('header', 'Role Editor · '.$role->name)

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.roles.index') }}" class="text-xs text-gray-500 dark:text-gray-400 hover:text-gray-800 hover:dark:text-white/90">← Back to Roles</a>
            @if ($role->is_system)
                <span class="px-3 py-1 rounded-full text-xs bg-warning-50 dark:bg-warning-500/15 text-warning-600 dark:text-orange-400">System Role (Name Protected)</span>
            @endif
        </div>

        <form method="POST" action="{{ route('admin.roles.update', $role) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-6 grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Role Name</label>
                    <input type="text" name="name" value="{{ old('name', $role->name) }}"
                           @readonly($role->is_system || ! auth()->user()->can('roles.update'))
                           required
                           class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90 {{ $role->is_system ? 'opacity-70' : '' }}">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Description</label>
                    <input type="text" name="description" value="{{ old('description', $role->description) }}"
                           @readonly(! auth()->user()->can('roles.update'))
                           class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-5">
                @foreach ($permissionsByModule as $module => $permissions)
                    <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-5 space-y-3"
                         x-data="{
                            toggleAll(checked) {
                                $el.querySelectorAll('input[type=checkbox]:not(:disabled)').forEach(cb => cb.checked = checked);
                            }
                         }">
                        <div class="flex items-center justify-between border-b border-gray-200 dark:border-gray-800 pb-2.5">
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-brand-500 dark:text-brand-400">{{ $module }}</h3>
                            @can('roles.update')
                                @if ($role->name !== 'super_admin')
                                    <div class="flex gap-2 text-[11px]">
                                        <button type="button" @click="toggleAll(true)" class="text-gray-500 dark:text-gray-400 hover:text-gray-800 hover:dark:text-white/90 cursor-pointer">All</button>
                                        <span class="text-gray-700">/</span>
                                        <button type="button" @click="toggleAll(false)" class="text-gray-500 dark:text-gray-400 hover:text-gray-800 hover:dark:text-white/90 cursor-pointer">None</button>
                                    </div>
                                @endif
                            @endcan
                        </div>

                        <div class="space-y-2.5">
                            @foreach ($permissions as $permission)
                                @php
                                    $checked = in_array($permission->name, $assignedPermissions, true);
                                    $actorCanGrant = auth()->user()->hasRole('super_admin') || in_array($permission->name, $actorPermissions, true);
                                    $canEditField = auth()->user()->can('roles.update') && $role->name !== 'super_admin' && ($actorCanGrant || $checked);
                                @endphp
                                <label class="flex items-start gap-2.5 text-sm {{ $canEditField ? 'cursor-pointer' : 'opacity-70 cursor-not-allowed' }}">
                                    <input type="checkbox"
                                           name="permissions[]"
                                           value="{{ $permission->name }}"
                                           @checked($checked)
                                           @disabled(! $canEditField)
                                           class="mt-1 rounded border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                                    @if (! $canEditField && $checked)
                                        <input type="hidden" name="permissions[]" value="{{ $permission->name }}">
                                    @endif
                                    <span>
                                        <span class="block font-mono text-xs text-gray-800 dark:text-white/90">{{ $permission->name }}</span>
                                        @if ($permission->description)
                                            <span class="block text-xs text-gray-500 dark:text-gray-400">{{ $permission->description }}</span>
                                        @endif
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            @can('roles.update')
                <div class="flex justify-end">
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-brand-500 text-white text-xs font-semibold uppercase tracking-wider hover:bg-brand-600 transition cursor-pointer">
                        Save Role & Permissions
                    </button>
                </div>
            @endcan
        </form>
    </div>
@endsection
