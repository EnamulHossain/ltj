@extends('admin.layouts.app')

@section('title', 'Brands')
@section('header', 'Brands')

@section('content')
    <div class="space-y-6"
         x-data="{
            open: {{ $errors->any() ? 'true' : 'false' }},
            editId: {{ old('_edit_id') ? (int) old('_edit_id') : 'null' }},
            action: '{{ old('_edit_id') ? route('admin.brands.update', (int) old('_edit_id')) : route('admin.brands.store') }}',
            name: @js(old('name', '')),
            description: @js(old('description', '')),
            status: '{{ old('status', 'active') }}',
            existing: null,
            removeExisting: false,
            preview: null,
            addNew() {
                this.editId = null; this.action = '{{ route('admin.brands.store') }}';
                this.name = ''; this.description = ''; this.status = 'active';
                this.existing = null; this.removeExisting = false; this.clear(); this.open = true;
            },
            edit(b) {
                this.editId = b.id; this.action = b.url;
                this.name = b.name; this.description = b.description ?? ''; this.status = b.status;
                this.existing = b.logo; this.removeExisting = false; this.clear(); this.open = true;
            },
            pick(e) { const f = e.target.files[0]; this.preview = f ? URL.createObjectURL(f) : null; if (f) this.removeExisting = false; },
            clear() { this.preview = null; if ($refs.file) $refs.file.value = ''; }
         }"
         @keydown.escape.window="open = false">

        <div class="flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                {{ $brands->count() }} {{ \Illuminate\Support\Str::plural('brand', $brands->count()) }},
                {{ $brands->where('status', 'active')->count() }} active.
            </p>
            @can('brands.create')
                <button type="button" @click="addNew()"
                        class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white hover:bg-brand-600 transition cursor-pointer">
                    + Add brand
                </button>
            @endcan
        </div>

        {{-- Add brand modal --}}
        @canany(['brands.create', 'brands.update'])
        <div x-show="open" x-cloak
             class="fixed inset-0 z-99999 flex items-start justify-center overflow-y-auto overscroll-contain p-4 sm:p-8"
             role="dialog" aria-modal="true" aria-labelledby="brand-modal-title">
            <div x-show="open" x-transition.opacity @click="open = false" class="fixed inset-0 bg-gray-400/50 dark:bg-black/60"></div>

            <section x-show="open" x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-4 scale-[0.98]"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     class="relative my-auto w-full max-w-xl rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 shadow-2xl">
                <header class="flex items-center justify-between gap-2 px-6 py-4 border-b border-gray-200 dark:border-gray-800">
                    <h2 id="brand-modal-title" class="text-base font-semibold text-gray-800 dark:text-white/90" x-text="editId ? 'Edit brand' : 'New brand'">New brand</h2>
                    <button type="button" @click="open = false" aria-label="Close"
                            class="rounded-lg p-1.5 text-gray-500 dark:text-gray-400 hover:bg-gray-100 hover:dark:bg-white/5 hover:text-gray-800 hover:dark:text-white/90 transition cursor-pointer">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </header>

                <form method="POST" :action="action" enctype="multipart/form-data" class="p-5">
                    @csrf
                    <template x-if="editId">
                        <div>
                            <input type="hidden" name="_method" value="PUT">
                            <input type="hidden" name="_edit_id" :value="editId">
                        </div>
                    </template>


                    <div class="space-y-4 min-w-0">
                        <div>
                            <label for="name" class="block text-sm text-gray-700 dark:text-gray-300 mb-1.5">Name</label>
                            <input id="name" type="text" name="name" required x-model="name" placeholder="e.g. Nike"
                                   class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2.5 text-sm text-gray-800 dark:text-white/90 placeholder:text-gray-400 placeholder:dark:text-gray-500 focus:border-brand-300 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                        </div>
                        <div>
                            <label for="description" class="block text-sm text-gray-700 dark:text-gray-300 mb-1.5">Description <span class="text-gray-400 dark:text-gray-500">(optional)</span></label>
                            <textarea id="description" name="description" rows="2" maxlength="1000" x-model="description" class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2.5 text-sm text-gray-800 dark:text-white/90 placeholder:text-gray-400 placeholder:dark:text-gray-500 focus:border-brand-300 focus:outline-none focus:ring-2 focus:ring-brand-500/20"></textarea>
                        </div>
                        <div class="flex items-center gap-4">
                            <label class="group relative flex h-16 w-16 flex-shrink-0 cursor-pointer items-center justify-center overflow-hidden rounded-xl border border-dashed border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 transition hover:border-brand-300 focus-within:border-brand-300 focus-within:ring-2 focus-within:ring-brand-500/20">
                                <input type="file" name="logo" x-ref="file" @change="pick($event)"
                                       accept="image/png,image/jpeg,image/webp" class="sr-only">
                                <template x-if="preview || (existing && !removeExisting)">
                                    <img :src="preview || existing" alt="Logo preview" class="absolute inset-0 h-full w-full object-cover">
                                </template>
                                <svg x-show="!preview && !(existing && !removeExisting)" class="h-5 w-5 text-gray-500 dark:text-gray-400 group-hover:text-brand-500 group-hover:dark:text-brand-400 transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            </label>
                            <div class="text-sm">
                                <span class="block text-gray-700 dark:text-gray-300">Logo <span class="text-gray-400 dark:text-gray-500">(optional)</span></span>
                                <span class="block text-xs text-gray-500 dark:text-gray-400">JPG, PNG or WebP, up to 2 MB</span>
                                <button type="button" x-show="preview || (existing && !removeExisting)" x-cloak
                                        @click="preview ? clear() : removeExisting = true"
                                        class="text-xs text-gray-500 dark:text-gray-400 hover:text-error-600 hover:dark:text-error-500 cursor-pointer">Remove</button>
                                <input type="hidden" name="remove_logo" value="1" :disabled="!removeExisting">
                            </div>
                        </div>
                        <div class="flex flex-wrap items-end justify-between gap-4">
                            <fieldset>
                                <legend class="text-sm text-gray-700 dark:text-gray-300 mb-2">Status</legend>
                                <div class="inline-flex rounded-xl bg-gray-50 dark:bg-gray-900 p-1 border border-gray-200 dark:border-gray-800" role="radiogroup">
                                    <label class="cursor-pointer">
                                        <input type="radio" name="status" value="active" x-model="status" class="sr-only peer">
                                        <span class="block rounded-lg px-4 py-1.5 text-sm text-gray-500 dark:text-gray-400 transition peer-checked:bg-success-50 peer-checked:dark:bg-success-500/15 peer-checked:text-success-600 peer-checked:dark:text-success-500 peer-checked:font-semibold">Active</span>
                                    </label>
                                    <label class="cursor-pointer">
                                        <input type="radio" name="status" value="inactive" x-model="status" class="sr-only peer">
                                        <span class="block rounded-lg px-4 py-1.5 text-sm text-gray-500 dark:text-gray-400 transition peer-checked:bg-gray-200 peer-checked:dark:bg-gray-700 peer-checked:text-gray-800 peer-checked:dark:text-white/90 peer-checked:font-semibold">Inactive</span>
                                    </label>
                                </div>
                            </fieldset>
                            <button type="submit"
                                    class="rounded-xl bg-brand-500 px-6 py-2.5 text-sm font-semibold text-white hover:bg-brand-600 transition cursor-pointer" x-text="editId ? 'Save changes' : 'Add brand'">Add brand</button>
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
        @endcanany

        {{-- Brand list --}}
        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 dark:bg-white/3 text-xs uppercase text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-800">
                        <tr>
                            <th class="px-5 py-3.5">Brand</th>
                            <th class="px-5 py-3.5">Description</th>
                            <th class="px-5 py-3.5">Products</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Created</th>
                            <th class="px-5 py-3.5"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @forelse ($brands as $brand)
                            <tr class="{{ $brand->status === 'inactive' ? 'opacity-70' : '' }}">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        @if ($brand->logo_url)
                                            <img src="{{ $brand->logo_url }}" alt="" class="h-10 w-10 flex-shrink-0 rounded-lg object-cover border border-gray-200 dark:border-gray-800">
                                        @else
                                            <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg border border-dashed border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 font-semibold text-brand-500 dark:text-brand-400">{{ \Illuminate\Support\Str::of($brand->name)->substr(0, 1)->upper() }}</div>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="font-medium text-gray-800 dark:text-white/90">{{ $brand->name }}</p>
                                            <p class="font-mono text-xs text-gray-500 dark:text-gray-400">{{ $brand->slug }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 max-w-xs text-gray-700 dark:text-gray-300"><span class="line-clamp-2">{{ $brand->description ?: '—' }}</span></td>
                                <td class="px-5 py-3.5 text-gray-700 dark:text-gray-300">{{ $brand->products_count }}</td>
                                <td class="px-5 py-3.5">
                                    @can('brands.update')
                                        <form method="POST" action="{{ route('admin.brands.updateStatus', $brand) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $brand->status === 'active' ? 'inactive' : 'active' }}">
                                            <button type="submit" title="Change to {{ $brand->status === 'active' ? 'inactive' : 'active' }}"
                                                    class="rounded-full px-3 py-1 text-xs font-medium capitalize transition cursor-pointer {{ $brand->status === 'active' ? 'bg-success-50 dark:bg-success-500/15 text-success-600 dark:text-success-500 hover:bg-success-50 hover:dark:bg-success-500/15' : 'bg-gray-100 dark:bg-white/5 text-gray-500 dark:text-gray-400 hover:bg-gray-200 hover:dark:bg-gray-700' }}">{{ $brand->status }}</button>
                                        </form>
                                    @else
                                        <span class="inline-block rounded-full px-3 py-1 text-xs font-medium capitalize {{ $brand->status === 'active' ? 'bg-success-50 dark:bg-success-500/15 text-success-600 dark:text-success-500' : 'bg-gray-100 dark:bg-white/5 text-gray-500 dark:text-gray-400' }}">{{ $brand->status }}</span>
                                    @endcan
                                </td>
                                <td class="px-5 py-3.5 text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">{{ $brand->created_at->format('M d, Y') }}</td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1">
                                    @can('brands.update')
                                        <button type="button" aria-label="Edit {{ $brand->name }}" title="Edit"
                                                @click="edit(@js(["id" => $brand->id, "name" => $brand->name, "description" => $brand->description, "status" => $brand->status, "logo" => $brand->logo_url, "url" => route("admin.brands.update", $brand)]))"
                                                class="rounded-lg p-1.5 text-gray-500 dark:text-gray-400 hover:bg-brand-50 hover:dark:bg-brand-500/15 hover:text-brand-500 hover:dark:text-brand-400 transition cursor-pointer">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                        </button>
                                    @endcan
                                    @can('brands.delete')
                                        <form method="POST" action="{{ route('admin.brands.destroy', $brand) }}" data-confirm="Delete {{ $brand->name }}? Its products will have no brand.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Delete {{ $brand->name }}" title="Delete"
                                                    class="rounded-lg p-1.5 text-gray-500 dark:text-gray-400 hover:bg-error-50 hover:dark:bg-error-500/15 hover:text-error-600 hover:dark:text-error-500 transition cursor-pointer">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                            </button>
                                        </form>
                                    @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-14 text-center">
                                    <p class="text-base font-medium text-gray-800 dark:text-white/90">No brands yet</p>
                                    @can('brands.create')
                                        <button type="button" @click="addNew()" class="mt-4 rounded-xl bg-brand-500 px-5 py-2 text-sm font-semibold text-white hover:bg-brand-600 transition cursor-pointer">Add brand</button>
                                    @endcan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
