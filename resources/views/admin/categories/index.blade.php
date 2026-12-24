@extends('admin.layouts.app')

@section('title', 'Categories')
@section('header', 'Categories & Subcategories')

@section('content')
    <div class="space-y-6"
         x-data="{
            open: {{ $errors->any() ? 'true' : 'false' }},
            type: '{{ old('parent_id') ? 'sub' : 'parent' }}',
            parentId: '{{ old('parent_id') }}',
            q: '',
            filter: 'all',
            openParent() { this.type = 'parent'; this.parentId = ''; this.open = true; },
            openSub(id) { this.type = 'sub'; this.parentId = String(id); this.open = true; },
            visible(name, children, status) {
                const term = this.q.trim().toLowerCase();
                const hit = !term || name.includes(term) || children.some((c) => c.includes(term));
                const state = this.filter === 'all' || this.filter === status;
                return hit && state;
            },
            status: '{{ old('status', 'active') }}',
            preview: null,
            pick(e) {
                const f = e.target.files[0];
                this.preview = f ? URL.createObjectURL(f) : null;
            },
            clear() { this.preview = null; $refs.file.value = ''; }
         }"
         @keydown.escape.window="open = false">


        @php
            $totalSub = $categories->sum(fn ($c) => $c->children->count());
            $totalProducts = $categories->sum('products_count');
            $inactive = $categories->where('status', 'inactive')->count() + $categories->sum(fn ($c) => $c->children->where('status', 'inactive')->count());
        @endphp

        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach ([['Parent categories', $categories->count()], ['Subcategories', $totalSub], ['Products tagged', $totalProducts], ['Inactive', $inactive]] as [$label, $value])
                <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-4">
                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ $label }}</div>
                    <div class="mt-1 text-2xl font-semibold text-gray-800 dark:text-white/90">{{ $value }}</div>
                </div>
            @endforeach
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3">
                <div class="relative">
                    <x-svg.search class="pointer-events-none absolute start-3.5 top-1/2 size-5 -translate-y-1/2 text-gray-400" />
                    <input type="search" x-model="q" placeholder="Search categories..." aria-label="Search categories"
                           class="h-11 w-64 rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent ps-11 pe-4 text-sm text-gray-800 dark:text-white/90 placeholder:text-gray-400 focus:border-brand-300 focus:outline-none focus:ring-3 focus:ring-brand-500/10">
                </div>
                <div class="inline-flex rounded-lg bg-gray-100 dark:bg-gray-900 p-0.5 border border-gray-200 dark:border-gray-800" role="tablist">
                    @foreach (['all' => 'All', 'active' => 'Active', 'inactive' => 'Inactive'] as $key => $label)
                        <button type="button" role="tab" @click="filter = '{{ $key }}'" :aria-selected="filter === '{{ $key }}'"
                                :class="filter === '{{ $key }}' ? 'bg-white dark:bg-gray-800 text-gray-900 dark:text-white shadow-theme-xs' : 'text-gray-500 dark:text-gray-400'"
                                class="rounded-md px-3.5 py-1.5 text-sm font-medium transition cursor-pointer">{{ $label }}</button>
                    @endforeach
                </div>
            </div>
            @can('categories.create')
                <button type="button" @click="openParent()"
                        class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs hover:bg-brand-600 transition cursor-pointer">
                    <x-svg.plus class="size-4" /> Add category
                </button>
            @endcan
        </div>

        @can('categories.create')
        <div x-show="open" x-cloak
             class="fixed inset-0 z-99999 flex items-start justify-center overflow-y-auto overscroll-contain p-4 sm:p-8"
             role="dialog" aria-modal="true" aria-labelledby="category-modal-title">
            <div x-show="open" x-transition.opacity @click="open = false" class="fixed inset-0 bg-gray-400/50 dark:bg-black/60 backdrop-blur-sm"></div>

            <section x-show="open" x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-4 scale-[0.98]"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     class="relative my-auto w-full max-w-4xl rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 shadow-2xl">
            <header class="flex items-center justify-between gap-2 px-6 py-4 border-b border-gray-200 dark:border-gray-800">
                <h2 id="category-modal-title" class="text-base font-semibold text-gray-800 dark:text-white/90">New category</h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mr-auto ml-3 hidden sm:block">A category with no parent is a parent category.</p>
                <button type="button" @click="open = false" aria-label="Close"
                        class="rounded-lg p-1.5 text-gray-500 dark:text-gray-400 hover:bg-gray-100 hover:dark:bg-white/5 hover:text-gray-800 hover:dark:text-white/90 transition cursor-pointer">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </header>

            <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data"
                  class="grid lg:grid-cols-[220px_1fr] gap-8 p-6">
                @csrf

                {{-- Image --}}
                <div>
                    <span class="block text-sm text-gray-700 dark:text-gray-300 mb-2">Image</span>
                    <label class="group relative flex aspect-square w-full max-w-[220px] cursor-pointer items-center justify-center overflow-hidden rounded-2xl border border-dashed border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 transition hover:border-brand-300 focus-within:border-brand-300 focus-within:ring-2 focus-within:ring-brand-500/20">
                        <input type="file" name="image" x-ref="file" @change="pick($event)"
                               accept="image/png,image/jpeg,image/webp" class="sr-only">
                        <template x-if="preview">
                            <img :src="preview" alt="Selected image preview" class="absolute inset-0 h-full w-full object-cover">
                        </template>
                        <span x-show="!preview" class="flex flex-col items-center gap-2 px-4 text-center text-gray-500 dark:text-gray-400 group-hover:text-brand-500 group-hover:dark:text-brand-400 transition">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0021.75 19.5v-15A1.5 1.5 0 0020.25 3H3.75A1.5 1.5 0 002.25 4.5v15A1.5 1.5 0 003.75 21zM14.25 8.25h.008v.008h-.008V8.25z"/></svg>
                            <span class="text-xs leading-snug">Click to choose an image<br>JPG, PNG or WebP, up to 2 MB</span>
                        </span>
                    </label>
                    <button type="button" x-show="preview" x-cloak @click="clear()"
                            class="mt-2 text-xs text-gray-500 dark:text-gray-400 hover:text-error-600 hover:dark:text-error-500 cursor-pointer">Remove image</button>
                </div>

                {{-- Fields --}}
                <div class="space-y-5 min-w-0">
                    <fieldset>
                        <legend class="text-sm text-gray-700 dark:text-gray-300 mb-2">This is a</legend>
                        <div class="inline-flex rounded-xl bg-gray-50 dark:bg-gray-900 p-1 border border-gray-200 dark:border-gray-800" role="radiogroup">
                            <label class="cursor-pointer">
                                <input type="radio" x-model="type" value="parent" class="sr-only peer">
                                <span class="block rounded-lg px-4 py-1.5 text-sm text-gray-500 dark:text-gray-400 transition peer-checked:bg-brand-500 peer-checked:text-white dark:peer-checked:text-white peer-checked:font-semibold peer-focus-visible:ring-2 peer-focus-visible:ring-brand-500/20">Parent category</span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" x-model="type" value="sub" class="sr-only peer">
                                <span class="block rounded-lg px-4 py-1.5 text-sm text-gray-500 dark:text-gray-400 transition peer-checked:bg-brand-500 peer-checked:text-white dark:peer-checked:text-white peer-checked:font-semibold peer-focus-visible:ring-2 peer-focus-visible:ring-brand-500/20">Subcategory</span>
                            </label>
                        </div>
                    </fieldset>

                    <div x-show="type === 'sub'" x-cloak x-transition.opacity>
                        <label for="parent_id" class="block text-sm text-gray-700 dark:text-gray-300 mb-1.5">Belongs to</label>
                        <select id="parent_id" name="parent_id" x-model="parentId" :disabled="type !== 'sub'" :required="type === 'sub'"
                                class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2.5 text-sm text-gray-800 dark:text-white/90 focus:border-brand-300 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                            <option value="">Choose a parent category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" >{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @if ($categories->isEmpty())
                            <p class="mt-1.5 text-xs text-warning-600 dark:text-orange-400">Add a parent category first.</p>
                        @endif
                    </div>

                    <div>
                        <label for="name" class="block text-sm text-gray-700 dark:text-gray-300 mb-1.5">Name</label>
                        <input id="name" type="text" name="name" required value="{{ old('name') }}" placeholder="e.g. Outerwear"
                               class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2.5 text-sm text-gray-800 dark:text-white/90 placeholder:text-gray-400 placeholder:dark:text-gray-500 focus:border-brand-300 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                    </div>

                    <div>
                        <label for="description" class="block text-sm text-gray-700 dark:text-gray-300 mb-1.5">Description <span class="text-gray-400 dark:text-gray-500">(optional)</span></label>
                        <textarea id="description" name="description" rows="3" maxlength="1000"
                                  class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2.5 text-sm text-gray-800 dark:text-white/90 placeholder:text-gray-400 placeholder:dark:text-gray-500 focus:border-brand-300 focus:outline-none focus:ring-2 focus:ring-brand-500/20">{{ old('description') }}</textarea>
                    </div>

                    <div class="flex flex-wrap items-end justify-between gap-4 pt-1">
                        <fieldset>
                            <legend class="text-sm text-gray-700 dark:text-gray-300 mb-2">Status</legend>
                            <div class="inline-flex rounded-xl bg-gray-50 dark:bg-gray-900 p-1 border border-gray-200 dark:border-gray-800" role="radiogroup">
                                <label class="cursor-pointer">
                                    <input type="radio" name="status" value="active" x-model="status" class="sr-only peer">
                                    <span class="block rounded-lg px-4 py-1.5 text-sm text-gray-500 dark:text-gray-400 transition peer-checked:bg-success-50 peer-checked:dark:bg-success-500/15 peer-checked:text-success-600 peer-checked:dark:text-success-500 peer-checked:font-semibold peer-focus-visible:ring-2 peer-focus-visible:ring-emerald-400/50">Active</span>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="status" value="inactive" x-model="status" class="sr-only peer">
                                    <span class="block rounded-lg px-4 py-1.5 text-sm text-gray-500 dark:text-gray-400 transition peer-checked:bg-gray-200 peer-checked:dark:bg-gray-700 peer-checked:text-gray-800 peer-checked:dark:text-white/90 peer-checked:font-semibold peer-focus-visible:ring-2 peer-focus-visible:ring-slate-400/50">Inactive</span>
                                </label>
                            </div>
                        </fieldset>

                        <button type="submit"
                                class="rounded-xl bg-brand-500 px-6 py-2.5 text-sm font-semibold text-white hover:bg-brand-600 transition cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/20 focus-visible:ring-offset-2 focus-visible:ring-offset-white focus-visible:dark:ring-offset-gray-900"
                                x-text="type === 'sub' ? 'Add subcategory' : 'Add parent category'">Add parent category</button>
                    </div>

                    @if ($errors->any())
                        <ul class="rounded-lg border border-error-200 dark:border-error-500/30 bg-error-50 dark:bg-error-500/15 px-4 py-3 text-sm text-error-600 dark:text-error-500 space-y-1" role="alert">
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
            $switch = fn (string $status): string => $status === 'active' ? 'bg-brand-500' : 'bg-gray-200 dark:bg-white/10';
            $knob = fn (string $status): string => $status === 'active' ? 'translate-x-5' : 'translate-x-0.5';
        @endphp

        <div class="grid gap-6 xl:grid-cols-2">
            @foreach ($categories as $category)
                @php
                    $childNames = $category->children->map(fn ($c) => mb_strtolower($c->name))->values();
                @endphp
                <article x-show="visible(@js(mb_strtolower($category->name)), @js($childNames), '{{ $category->status }}')"
                         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-[0.98]" x-transition:enter-end="opacity-100 scale-100"
                         class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 overflow-hidden">
                    <div class="flex items-center gap-4 p-5 {{ $category->status === 'inactive' ? 'opacity-70' : '' }}">
                        @if ($category->image_url)
                            <img src="{{ $category->image_url }}" alt="" class="size-16 shrink-0 rounded-xl object-cover border border-gray-200 dark:border-gray-800">
                        @else
                            <div class="flex size-16 shrink-0 items-center justify-center rounded-xl bg-brand-50 dark:bg-brand-500/15 text-xl font-semibold text-brand-500">
                                {{ \Illuminate\Support\Str::of($category->name)->substr(0, 1)->upper() }}
                            </div>
                        @endif
                        <div class="min-w-0 flex-1">
                            <h3 class="truncate text-base font-semibold text-gray-800 dark:text-white/90">{{ $category->name }}</h3>
                            <p class="truncate text-sm text-gray-500 dark:text-gray-400">{{ $category->description ?: 'No description' }}</p>
                            <div class="mt-1.5 flex flex-wrap gap-2 text-xs">
                                <span class="rounded-full bg-gray-100 dark:bg-white/5 px-2.5 py-0.5 text-gray-600 dark:text-gray-400">{{ $category->products_count }} {{ \Illuminate\Support\Str::plural('product', $category->products_count) }}</span>
                                <span class="rounded-full bg-gray-100 dark:bg-white/5 px-2.5 py-0.5 text-gray-600 dark:text-gray-400">{{ $category->children->count() }} {{ \Illuminate\Support\Str::plural('subcategory', $category->children->count()) }}</span>
                            </div>
                        </div>
                        <div class="flex shrink-0 items-center gap-3">
                            @can('categories.update')
                                <form method="POST" action="{{ route('admin.categories.updateStatus', $category) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="{{ $category->status === 'active' ? 'inactive' : 'active' }}">
                                    <button type="submit" role="switch" aria-checked="{{ $category->status === 'active' ? 'true' : 'false' }}" aria-label="Toggle {{ $category->name }} status"
                                            title="{{ ucfirst($category->status) }} · click to change"
                                            class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-3 focus-visible:ring-brand-500/30 {{ $switch($category->status) }}">
                                        <span class="inline-block size-5 rounded-full bg-white shadow transition-transform {{ $knob($category->status) }}"></span>
                                    </button>
                                </form>
                            @else
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-medium capitalize {{ $category->status === 'active' ? 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500' : 'bg-gray-100 text-gray-600 dark:bg-white/5 dark:text-gray-400' }}">{{ $category->status }}</span>
                            @endcan
                            @can('categories.delete')
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                      data-confirm="Delete {{ $category->name }} and all its subcategories? Products become uncategorized.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="Delete {{ $category->name }}" title="Delete"
                                            class="rounded-lg p-2 text-gray-400 hover:bg-error-50 hover:text-error-600 dark:hover:bg-error-500/10 transition cursor-pointer">
                                        <x-svg.trash-bin class="size-5" />
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>

                    <div class="border-t border-gray-200 dark:border-gray-800 bg-gray-50/70 dark:bg-white/2">
                        @if ($category->children->isEmpty())
                            <p class="px-5 py-4 text-sm text-gray-500 dark:text-gray-400">No subcategories yet.</p>
                        @else
                            <ul class="divide-y divide-gray-200 dark:divide-gray-800">
                                @foreach ($category->children as $child)
                                    <li class="flex items-center gap-3 py-2.5 ps-6 pe-5 {{ $child->status === 'inactive' ? 'opacity-60' : '' }}">
                                        <span class="h-6 w-4 shrink-0 rounded-es-lg border-b border-s border-gray-300 dark:border-gray-700" aria-hidden="true"></span>
                                        @if ($child->image_url)
                                            <img src="{{ $child->image_url }}" alt="" class="size-9 shrink-0 rounded-lg object-cover border border-gray-200 dark:border-gray-800">
                                        @else
                                            <div class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-white dark:bg-white/5 border border-gray-200 dark:border-gray-800 text-xs font-semibold text-gray-500 dark:text-gray-400">
                                                {{ \Illuminate\Support\Str::of($child->name)->substr(0, 1)->upper() }}
                                            </div>
                                        @endif
                                        <div class="min-w-0 flex-1">
                                            <p class="truncate text-sm font-medium text-gray-800 dark:text-white/90">{{ $child->name }}</p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $child->products_count }} {{ \Illuminate\Support\Str::plural('product', $child->products_count) }}</p>
                                        </div>
                                        @can('categories.update')
                                            <form method="POST" action="{{ route('admin.categories.updateStatus', $child) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="{{ $child->status === 'active' ? 'inactive' : 'active' }}">
                                                <button type="submit" role="switch" aria-checked="{{ $child->status === 'active' ? 'true' : 'false' }}" aria-label="Toggle {{ $child->name }} status"
                                                        title="{{ ucfirst($child->status) }} · click to change"
                                                        class="relative inline-flex h-5 w-9 items-center rounded-full transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-3 focus-visible:ring-brand-500/30 {{ $switch($child->status) }}">
                                                    <span class="inline-block size-4 rounded-full bg-white shadow transition-transform {{ $child->status === 'active' ? 'translate-x-4.5' : 'translate-x-0.5' }}"></span>
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs capitalize text-gray-500 dark:text-gray-400">{{ $child->status }}</span>
                                        @endcan
                                        @can('categories.delete')
                                            <form method="POST" action="{{ route('admin.categories.destroy', $child) }}"
                                                  data-confirm="Delete {{ $child->name }}? Products become uncategorized.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" aria-label="Delete {{ $child->name }}" title="Delete"
                                                        class="rounded-lg p-1.5 text-gray-400 hover:bg-error-50 hover:text-error-600 dark:hover:bg-error-500/10 transition cursor-pointer">
                                                    <x-svg.trash-bin class="size-4" />
                                                </button>
                                            </form>
                                        @endcan
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        @can('categories.create')
                            <button type="button" @click="openSub({{ $category->id }})"
                                    class="flex w-full items-center gap-2 border-t border-gray-200 dark:border-gray-800 px-5 py-3 text-sm font-medium text-brand-500 hover:bg-brand-50/60 dark:hover:bg-brand-500/10 transition cursor-pointer">
                                <x-svg.plus class="size-4" /> Add subcategory
                            </button>
                        @endcan
                    </div>
                </article>
            @endforeach
        </div>

        @if ($categories->isEmpty())
            <div class="rounded-2xl border border-dashed border-gray-300 dark:border-gray-700 px-6 py-14 text-center">
                <p class="text-base font-medium text-gray-800 dark:text-white/90">No categories yet</p>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Add a parent category first, then group products under it.</p>
                @can('categories.create')
                    <button type="button" @click="openParent()" class="mt-5 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600 transition cursor-pointer">Add category</button>
                @endcan
            </div>
        @else
            <p x-show="@js($categories->pluck('name')->map(fn ($n) => mb_strtolower($n))->all()).every((n) => !n.includes(q.trim().toLowerCase())) && q.trim() !== ''" x-cloak
               class="rounded-2xl border border-dashed border-gray-300 dark:border-gray-700 px-6 py-10 text-center text-sm text-gray-500 dark:text-gray-400">No categories match your search.</p>
        @endif
    </div>
@endsection
