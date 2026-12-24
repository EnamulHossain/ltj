@extends('admin.layouts.app')

@section('title', 'Sizes')
@section('header', 'Sizes')

@section('content')
    <div class="space-y-6">
        @can('sizes.create')
        <form method="POST" action="{{ route('admin.sizes.store') }}"  class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4 items-end">
            @csrf
            <div>
                <label for="name" class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Size</label>
                <input id="name" type="text" name="name" required maxlength="50" value="{{ old('name') }}" placeholder="e.g. XL or 42" class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2.5 text-sm text-gray-800 dark:text-white/90 placeholder:text-gray-400 placeholder:dark:text-gray-500 focus:border-brand-300 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
            </div>
            <div>
                <label for="sort_order" class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Sort order</label>
                <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', 0) }}" class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2.5 text-sm text-gray-800 dark:text-white/90 placeholder:text-gray-400 placeholder:dark:text-gray-500 focus:border-brand-300 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
            </div>
            <div>
                <label for="status" class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Status</label>
                <select id="status" name="status" class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2.5 text-sm text-gray-800 dark:text-white/90 placeholder:text-gray-400 placeholder:dark:text-gray-500 focus:border-brand-300 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                    <option value="active" @selected(old('status', 'active') === 'active')>Active</option>
                    <option value="inactive" @selected(old('status') === 'inactive')>Inactive</option>
                </select>
            </div>
            <div><button type="submit" class="rounded-xl bg-brand-500 px-6 py-2.5 text-sm font-semibold text-white hover:bg-brand-600 transition cursor-pointer">Add size</button></div>

            @if ($errors->any())
                <ul class="sm:col-span-2 lg:col-span-4 rounded-lg border border-error-200 dark:border-error-500/30 bg-error-50 dark:bg-error-500/15 px-4 py-3 text-sm text-error-600 dark:text-error-500 space-y-1" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </form>
        @endcan

        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 divide-y divide-gray-200 dark:divide-gray-800">
            @forelse ($sizes as $size)
                <div class="flex items-center gap-4 px-4 py-3 {{ $size->status === 'inactive' ? 'opacity-70' : '' }}">
                    <span class="flex h-10 min-w-10 items-center justify-center rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 px-2 text-sm font-semibold text-brand-500 dark:text-brand-400">{{ $size->name }}</span>
                    <p class="flex-1 text-xs text-gray-500 dark:text-gray-400">Order {{ $size->sort_order }}</p>
                    @can('sizes.update')
                        <form method="POST" action="{{ route('admin.sizes.updateStatus', $size) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ $size->status === 'active' ? 'inactive' : 'active' }}">
                            <button type="submit" title="Change to {{ $size->status === 'active' ? 'inactive' : 'active' }}"
                                    class="rounded-full px-3 py-1 text-xs font-medium capitalize transition cursor-pointer {{ $size->status === 'active' ? 'bg-success-50 dark:bg-success-500/15 text-success-600 dark:text-success-500 hover:bg-success-50 hover:dark:bg-success-500/15' : 'bg-gray-100 dark:bg-white/5 text-gray-500 dark:text-gray-400 hover:bg-gray-200 hover:dark:bg-gray-700' }}">{{ $size->status }}</button>
                        </form>
                    @else
                        <span class="rounded-full px-3 py-1 text-xs font-medium capitalize {{ $size->status === 'active' ? 'bg-success-50 dark:bg-success-500/15 text-success-600 dark:text-success-500' : 'bg-gray-100 dark:bg-white/5 text-gray-500 dark:text-gray-400' }}">{{ $size->status }}</span>
                    @endcan
                    @can('sizes.delete')
                        <form method="POST" action="{{ route('admin.sizes.destroy', $size) }}" data-confirm="Delete {{ $size->name }}?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" aria-label="Delete {{ $size->name }}" title="Delete"
                                    class="rounded-lg p-1.5 text-gray-500 dark:text-gray-400 hover:bg-error-50 hover:dark:bg-error-500/15 hover:text-error-600 hover:dark:text-error-500 transition cursor-pointer">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </form>
                    @endcan
                </div>
            @empty
                <p class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">No sizes yet.</p>
            @endforelse
        </div>
    </div>
@endsection
