@extends('admin.layouts.app')

@section('title', 'Categories')
@section('header', 'Categories & Subcategories')

@section('content')
    <div class="space-y-6"
         x-data="{
            open: {{ $errors->any() ? 'true' : 'false' }},
            type: '{{ old('parent_id') ? 'sub' : 'parent' }}',
            status: '{{ old('status', 'active') }}',
            preview: null,
            pick(e) {
                const f = e.target.files[0];
                this.preview = f ? URL.createObjectURL(f) : null;
            },
            clear() { this.preview = null; $refs.file.value = ''; }
         }"
         @keydown.escape.window="open = false">

        <div class="flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm text-slate-400">
                {{ $categories->count() }} parent {{ \Illuminate\Support\Str::plural('category', $categories->count()) }},
                {{ $categories->sum(fn ($c) => $c->children->count()) }} subcategories.
            </p>
            @can('categories.create')
                <button type="button" @click="open = true"
                        class="rounded-xl bg-[#C8A96E] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-slate-950 hover:bg-[#d8bb84] transition cursor-pointer">
                    + Add category
                </button>
            @endcan
        </div>

        @can('categories.create')
        <div x-show="open" x-cloak
             class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto p-4 sm:p-8"
             role="dialog" aria-modal="true" aria-labelledby="category-modal-title"
             x-effect="document.body.classList.toggle('overflow-hidden', open)">
            <div x-show="open" x-transition.opacity @click="open = false" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm"></div>

            <section x-show="open" x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-4 scale-[0.98]"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     class="relative my-auto w-full max-w-4xl rounded-2xl border border-slate-800 bg-slate-900 shadow-2xl">
            <header class="flex items-center justify-between gap-2 px-6 py-4 border-b border-slate-800">
                <h2 id="category-modal-title" class="text-base font-semibold text-white">New category</h2>
                <p class="text-xs text-slate-500 mr-auto ml-3 hidden sm:block">A category with no parent is a parent category.</p>
                <button type="button" @click="open = false" aria-label="Close"
                        class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-800 hover:text-white transition cursor-pointer">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </header>

            <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data"
                  class="grid lg:grid-cols-[220px_1fr] gap-8 p-6">
                @csrf

                {{-- Image --}}
                <div>
                    <span class="block text-sm text-slate-300 mb-2">Image</span>
                    <label class="group relative flex aspect-square w-full max-w-[220px] cursor-pointer items-center justify-center overflow-hidden rounded-2xl border border-dashed border-slate-600 bg-slate-950 transition hover:border-[#C8A96E] focus-within:border-[#C8A96E] focus-within:ring-2 focus-within:ring-[#C8A96E]/40">
                        <input type="file" name="image" x-ref="file" @change="pick($event)"
                               accept="image/png,image/jpeg,image/webp" class="sr-only">
                        <template x-if="preview">
                            <img :src="preview" alt="Selected image preview" class="absolute inset-0 h-full w-full object-cover">
                        </template>
                        <span x-show="!preview" class="flex flex-col items-center gap-2 px-4 text-center text-slate-500 group-hover:text-[#C8A96E] transition">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0021.75 19.5v-15A1.5 1.5 0 0020.25 3H3.75A1.5 1.5 0 002.25 4.5v15A1.5 1.5 0 003.75 21zM14.25 8.25h.008v.008h-.008V8.25z"/></svg>
                            <span class="text-xs leading-snug">Click to choose an image<br>JPG, PNG or WebP, up to 2 MB</span>
                        </span>
                    </label>
                    <button type="button" x-show="preview" x-cloak @click="clear()"
                            class="mt-2 text-xs text-slate-400 hover:text-rose-300 cursor-pointer">Remove image</button>
                </div>

                {{-- Fields --}}
                <div class="space-y-5 min-w-0">
                    <fieldset>
                        <legend class="text-sm text-slate-300 mb-2">This is a</legend>
                        <div class="inline-flex rounded-xl bg-slate-950 p-1 border border-slate-800" role="radiogroup">
                            <label class="cursor-pointer">
                                <input type="radio" x-model="type" value="parent" class="sr-only peer">
                                <span class="block rounded-lg px-4 py-1.5 text-sm text-slate-400 transition peer-checked:bg-[#C8A96E] peer-checked:text-slate-950 peer-checked:font-semibold peer-focus-visible:ring-2 peer-focus-visible:ring-[#C8A96E]/60">Parent category</span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" x-model="type" value="sub" class="sr-only peer">
                                <span class="block rounded-lg px-4 py-1.5 text-sm text-slate-400 transition peer-checked:bg-[#C8A96E] peer-checked:text-slate-950 peer-checked:font-semibold peer-focus-visible:ring-2 peer-focus-visible:ring-[#C8A96E]/60">Subcategory</span>
                            </label>
                        </div>
                    </fieldset>

                    <div x-show="type === 'sub'" x-cloak x-transition.opacity>
                        <label for="parent_id" class="block text-sm text-slate-300 mb-1.5">Belongs to</label>
                        <select id="parent_id" name="parent_id" :disabled="type !== 'sub'" :required="type === 'sub'"
                                class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2.5 text-sm text-white focus:border-[#C8A96E] focus:outline-none focus:ring-2 focus:ring-[#C8A96E]/30">
                            <option value="">Choose a parent category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('parent_id') == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @if ($categories->isEmpty())
                            <p class="mt-1.5 text-xs text-amber-300">Add a parent category first.</p>
                        @endif
                    </div>

                    <div>
                        <label for="name" class="block text-sm text-slate-300 mb-1.5">Name</label>
                        <input id="name" type="text" name="name" required value="{{ old('name') }}" placeholder="e.g. Outerwear"
                               class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2.5 text-sm text-white placeholder:text-slate-600 focus:border-[#C8A96E] focus:outline-none focus:ring-2 focus:ring-[#C8A96E]/30">
                    </div>

                    <div>
                        <label for="description" class="block text-sm text-slate-300 mb-1.5">Description <span class="text-slate-600">(optional)</span></label>
                        <textarea id="description" name="description" rows="3" maxlength="1000"
                                  class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2.5 text-sm text-white placeholder:text-slate-600 focus:border-[#C8A96E] focus:outline-none focus:ring-2 focus:ring-[#C8A96E]/30">{{ old('description') }}</textarea>
                    </div>

                    <div class="flex flex-wrap items-end justify-between gap-4 pt-1">
                        <fieldset>
                            <legend class="text-sm text-slate-300 mb-2">Status</legend>
                            <div class="inline-flex rounded-xl bg-slate-950 p-1 border border-slate-800" role="radiogroup">
                                <label class="cursor-pointer">
                                    <input type="radio" name="status" value="active" x-model="status" class="sr-only peer">
                                    <span class="block rounded-lg px-4 py-1.5 text-sm text-slate-400 transition peer-checked:bg-emerald-500/20 peer-checked:text-emerald-300 peer-checked:font-semibold peer-focus-visible:ring-2 peer-focus-visible:ring-emerald-400/50">Active</span>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="status" value="inactive" x-model="status" class="sr-only peer">
                                    <span class="block rounded-lg px-4 py-1.5 text-sm text-slate-400 transition peer-checked:bg-slate-700 peer-checked:text-white peer-checked:font-semibold peer-focus-visible:ring-2 peer-focus-visible:ring-slate-400/50">Inactive</span>
                                </label>
                            </div>
                        </fieldset>

                        <button type="submit"
                                class="rounded-xl bg-[#C8A96E] px-6 py-2.5 text-sm font-semibold text-slate-950 hover:bg-[#d8bb84] transition cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C8A96E]/60 focus-visible:ring-offset-2 focus-visible:ring-offset-slate-900"
                                x-text="type === 'sub' ? 'Add subcategory' : 'Add parent category'">Add parent category</button>
                    </div>

                    @if ($errors->any())
                        <ul class="rounded-lg border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-300 space-y-1" role="alert">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </form>
            </section>
        </div>
        @endcan

        @php
            $pill = fn ($status) => $status === 'active'
                ? 'bg-emerald-500/15 text-emerald-300 hover:bg-emerald-500/25'
                : 'bg-slate-800 text-slate-400 hover:bg-slate-700';
        @endphp

        @forelse ($categories as $category)
            <article class="rounded-2xl border border-slate-800 bg-slate-900 overflow-hidden {{ $category->status === 'inactive' ? 'opacity-70' : '' }}">
                {{-- Parent row --}}
                <div class="flex items-center gap-4 p-4 sm:p-5">
                    @if ($category->image_url)
                        <img src="{{ $category->image_url }}" alt="" class="h-14 w-14 flex-shrink-0 rounded-xl object-cover border border-slate-800">
                    @else
                        <div class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-xl border border-dashed border-slate-700 bg-slate-950 text-lg font-semibold text-[#C8A96E]">
                            {{ \Illuminate\Support\Str::of($category->name)->substr(0, 1)->upper() }}
                        </div>
                    @endif

                    <div class="min-w-0 flex-1">
                        <h3 class="truncate text-base font-semibold text-white">{{ $category->name }}</h3>
                        <p class="truncate text-sm text-slate-400">
                            {{ $category->description ?: 'No description' }}
                        </p>
                        <p class="mt-0.5 text-xs text-slate-500">
                            {{ $category->products_count }} {{ \Illuminate\Support\Str::plural('product', $category->products_count) }}
                            &middot; {{ $category->children->count() }} {{ \Illuminate\Support\Str::plural('subcategory', $category->children->count()) }}
                        </p>
                    </div>

                    <div class="flex flex-shrink-0 items-center gap-2">
                        @can('categories.update')
                            <form method="POST" action="{{ route('admin.categories.updateStatus', $category) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ $category->status === 'active' ? 'inactive' : 'active' }}">
                                <button type="submit" title="Change to {{ $category->status === 'active' ? 'inactive' : 'active' }}"
                                        class="rounded-full px-3 py-1 text-xs font-medium capitalize transition cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C8A96E]/60 {{ $pill($category->status) }}">
                                    {{ $category->status }}
                                </button>
                            </form>
                        @else
                            <span class="rounded-full px-3 py-1 text-xs font-medium capitalize {{ $pill($category->status) }}">
                                {{ $category->status }}
                            </span>
                        @endcan
                        @can('categories.delete')
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                  onsubmit="return confirm('Delete {{ addslashes($category->name) }} and all its subcategories? Products become uncategorized.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" aria-label="Delete {{ $category->name }}" title="Delete"
                                        class="rounded-lg p-1.5 text-slate-500 hover:bg-rose-500/10 hover:text-rose-300 transition cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-400/50">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>

                {{-- Subcategories --}}
                @if ($category->children->isNotEmpty())
                    <ul class="border-t border-slate-800 bg-slate-950/40 py-1">
                        @foreach ($category->children as $child)
                            <li class="flex items-center gap-3 py-2 pl-10 pr-4 sm:pl-14 sm:pr-5 {{ $child->status === 'inactive' ? 'opacity-60' : '' }}">
                                <span class="h-px w-4 flex-shrink-0 bg-slate-700" aria-hidden="true"></span>
                                @if ($child->image_url)
                                    <img src="{{ $child->image_url }}" alt="" class="h-9 w-9 flex-shrink-0 rounded-lg object-cover border border-slate-800">
                                @else
                                    <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg border border-dashed border-slate-700 text-xs font-semibold text-slate-500">
                                        {{ \Illuminate\Support\Str::of($child->name)->substr(0, 1)->upper() }}
                                    </div>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm text-slate-100">{{ $child->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $child->products_count }} {{ \Illuminate\Support\Str::plural('product', $child->products_count) }}</p>
                                </div>
                                @can('categories.update')
                                    <form method="POST" action="{{ route('admin.categories.updateStatus', $child) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $child->status === 'active' ? 'inactive' : 'active' }}">
                                        <button type="submit" title="Change to {{ $child->status === 'active' ? 'inactive' : 'active' }}"
                                                class="rounded-full px-3 py-1 text-xs font-medium capitalize transition cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C8A96E]/60 {{ $pill($child->status) }}">
                                            {{ $child->status }}
                                        </button>
                                    </form>
                                @else
                                    <span class="rounded-full px-3 py-1 text-xs font-medium capitalize {{ $pill($child->status) }}">
                                        {{ $child->status }}
                                    </span>
                                @endcan
                                @can('categories.delete')
                                    <form method="POST" action="{{ route('admin.categories.destroy', $child) }}"
                                          onsubmit="return confirm('Delete {{ addslashes($child->name) }}? Products become uncategorized.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Delete {{ $child->name }}" title="Delete"
                                                class="rounded-lg p-1.5 text-slate-500 hover:bg-rose-500/10 hover:text-rose-300 transition cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-400/50">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </form>
                                @endcan
                            </li>
                        @endforeach
                    </ul>
                @endif
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-700 px-6 py-14 text-center">
                <p class="text-base font-medium text-white">No categories yet</p>
                <p class="mt-1 text-sm text-slate-400">Add a parent category first, then group products under it.</p>
                @can('categories.create')
                    <button type="button" @click="open = true"
                            class="mt-5 rounded-xl bg-[#C8A96E] px-5 py-2 text-sm font-semibold text-slate-950 hover:bg-[#d8bb84] transition cursor-pointer">
                        Add category
                    </button>
                @endcan
            </div>
        @endforelse
    </div>
@endsection
