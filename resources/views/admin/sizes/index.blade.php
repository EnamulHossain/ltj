@extends('admin.layouts.app')

@section('title', 'Sizes')
@section('header', 'Sizes')

@section('content')
    <div class="space-y-6">
        <form method="POST" action="{{ route('admin.sizes.store') }}"  class="rounded-2xl border border-slate-800 bg-slate-900 p-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4 items-end">
            @csrf
            <div>
                <label for="name" class="block text-xs text-slate-400 mb-1">Size</label>
                <input id="name" type="text" name="name" required maxlength="50" value="{{ old('name') }}" placeholder="e.g. XL or 42" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2.5 text-sm text-white placeholder:text-slate-600 focus:border-[#C8A96E] focus:outline-none focus:ring-2 focus:ring-[#C8A96E]/30">
            </div>
            <div>
                <label for="sort_order" class="block text-xs text-slate-400 mb-1">Sort order</label>
                <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', 0) }}" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2.5 text-sm text-white placeholder:text-slate-600 focus:border-[#C8A96E] focus:outline-none focus:ring-2 focus:ring-[#C8A96E]/30">
            </div>
            <div>
                <label for="status" class="block text-xs text-slate-400 mb-1">Status</label>
                <select id="status" name="status" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2.5 text-sm text-white placeholder:text-slate-600 focus:border-[#C8A96E] focus:outline-none focus:ring-2 focus:ring-[#C8A96E]/30">
                    <option value="active" @selected(old('status', 'active') === 'active')>Active</option>
                    <option value="inactive" @selected(old('status') === 'inactive')>Inactive</option>
                </select>
            </div>
            <div><button type="submit" class="rounded-xl bg-[#C8A96E] px-6 py-2.5 text-sm font-semibold text-slate-950 hover:bg-[#d8bb84] transition cursor-pointer">Add size</button></div>

            @if ($errors->any())
                <ul class="sm:col-span-2 lg:col-span-4 rounded-lg border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-300 space-y-1" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </form>

        <div class="rounded-2xl border border-slate-800 bg-slate-900 divide-y divide-slate-800">
            @forelse ($sizes as $size)
                <div class="flex items-center gap-4 px-4 py-3 {{ $size->status === 'inactive' ? 'opacity-70' : '' }}">
                    <span class="flex h-10 min-w-10 items-center justify-center rounded-lg border border-slate-700 bg-slate-950 px-2 text-sm font-semibold text-[#C8A96E]">{{ $size->name }}</span>
                    <p class="flex-1 text-xs text-slate-500">Order {{ $size->sort_order }}</p>
                    <form method="POST" action="{{ route('admin.sizes.updateStatus', $size) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ $size->status === 'active' ? 'inactive' : 'active' }}">
                        <button type="submit" title="Change to {{ $size->status === 'active' ? 'inactive' : 'active' }}"
                                class="rounded-full px-3 py-1 text-xs font-medium capitalize transition cursor-pointer {{ $size->status === 'active' ? 'bg-emerald-500/15 text-emerald-300 hover:bg-emerald-500/25' : 'bg-slate-800 text-slate-400 hover:bg-slate-700' }}">{{ $size->status }}</button>
                    </form>
                    <form method="POST" action="{{ route('admin.sizes.destroy', $size) }}" onsubmit="return confirm('Delete {{ addslashes($size->name) }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" aria-label="Delete {{ $size->name }}" title="Delete"
                                class="rounded-lg p-1.5 text-slate-500 hover:bg-rose-500/10 hover:text-rose-300 transition cursor-pointer">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </form>
                </div>
            @empty
                <p class="px-6 py-12 text-center text-sm text-slate-400">No sizes yet.</p>
            @endforelse
        </div>
    </div>
@endsection
