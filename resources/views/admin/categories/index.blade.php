@extends('admin.layouts.app')

@section('title', 'Categories')
@section('header', 'Product Categories')

@section('content')
    <div class="space-y-6">
        <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
            <h2 class="text-sm font-semibold text-white mb-4">Categories</h2>
            <form method="POST" action="{{ route('admin.categories.store') }}" class="flex flex-wrap gap-3 mb-4">
                @csrf
                <input type="text" name="name" required placeholder="Category name"
                       class="rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                <input type="text" name="description" placeholder="Description (optional)"
                       class="flex-1 min-w-[200px] rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                <button type="submit" class="px-5 py-2 rounded-lg bg-[#C8A96E] text-slate-950 text-xs font-semibold uppercase cursor-pointer">Add Category</button>
            </form>
            @error('name') <p class="text-xs text-rose-400 mb-3">{{ $message }}</p> @enderror
            <div class="flex flex-wrap gap-2">
                @forelse ($categories as $category)
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category? Products keep existing but become uncategorized.')"
                          class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-slate-700 text-xs text-slate-200">
                        @csrf
                        @method('DELETE')
                        {{ $category->name }} <span class="text-slate-500">({{ $category->products_count }})</span>
                        <button type="submit" class="text-rose-400 hover:text-rose-300 cursor-pointer" title="Delete">&times;</button>
                    </form>
                @empty
                    <p class="text-xs text-slate-500">No categories yet.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
