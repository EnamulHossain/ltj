@extends('admin.layouts.app')

@section('title', 'Products')
@section('header', 'Product Catalog Management')

@section('content')
    <div x-data="{ showCreate: false }" class="space-y-6">
        <div class="flex items-center justify-between">
            <p class="text-sm text-gray-500 dark:text-gray-400">Manage FAST and PRESTIGE SKUs across Every 45 and Legacy collections.</p>
            @can('products.create')
                <button @click="showCreate = !showCreate"
                        class="px-4 py-2 rounded-xl bg-brand-500 text-white text-xs font-semibold uppercase tracking-wider hover:bg-brand-600 transition cursor-pointer">
                    <span x-text="showCreate ? 'Close Form' : '+ New Product'"></span>
                </button>
            @endcan
        </div>

        @can('products.create')
        <div x-show="showCreate" x-cloak class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-6">
            <h2 class="text-sm font-semibold text-gray-800 dark:text-white/90 mb-4">Create Product</h2>
            <form method="POST" action="{{ route('admin.products.store') }}" class="grid md:grid-cols-3 gap-4">
                @csrf
                <div>
                    <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">SKU</label>
                    <input type="text" name="sku" required placeholder="LTJ-FAST-005"
                           class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Name</label>
                    <input type="text" name="name" required
                           class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Collection</label>
                    <select name="collection_id" class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                        @foreach ($collections as $collection)
                            <option value="{{ $collection->id }}">{{ $collection->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Category</label>
                    <select name="category_id" class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                        <option value="">— None —</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Brand</label>
                    <select name="brand_id" class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                        <option value="">— None —</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Tier</label>
                    <select name="tier" class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                        <option value="fast">FAST</option>
                        <option value="prestige">PRESTIGE</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Base Price ($)</label>
                    <input type="number" step="0.01" name="base_price" required
                           class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Stock Qty</label>
                    <input type="number" name="stock_qty" value="50" required
                           class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                </div>
                <div class="md:col-span-3 flex flex-wrap items-center justify-between gap-4 pt-2">
                    <div class="flex flex-wrap items-center gap-5">
                        <label class="inline-flex items-center gap-2 text-xs text-gray-700 dark:text-gray-300">
                            <input type="checkbox" name="is_customizable" value="1" class="rounded border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                            Customizable in Design Studio
                        </label>
                        <label class="inline-flex items-center gap-2 text-xs text-gray-700 dark:text-gray-300">
                            <input type="checkbox" name="enable_bargain" value="1" checked class="rounded border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                            Enable Bargain (Max 10% discount)
                        </label>
                    </div>
                    <button type="submit" class="px-5 py-2 rounded-lg bg-brand-500 text-white text-xs font-semibold uppercase cursor-pointer">
                        Save Product
                    </button>
                </div>
            </form>
        </div>
        @endcan

        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 dark:bg-white/3 text-xs uppercase text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-800">
                        <tr>
                            <th class="px-5 py-3.5">SKU</th>
                            <th class="px-5 py-3.5">Product</th>
                            <th class="px-5 py-3.5">Collection</th>
                            <th class="px-5 py-3.5">Category</th>
                            <th class="px-5 py-3.5">Brand</th>
                            <th class="px-5 py-3.5">Tier</th>
                            <th class="px-5 py-3.5">Price</th>
                            <th class="px-5 py-3.5">Stock</th>
                            <th class="px-5 py-3.5">Studio</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @foreach ($products as $product)
                            <tr class="hover:bg-gray-50 hover:dark:bg-white/3">
                                <td class="px-5 py-3.5 font-mono text-xs text-brand-500 dark:text-brand-400">{{ $product->sku }}</td>
                                <td class="px-5 py-3.5 font-medium text-gray-800 dark:text-white/90">{{ $product->name }}</td>
                                <td class="px-5 py-3.5 text-gray-700 dark:text-gray-300">{{ $product->collection?->name ?? '—' }}</td>
                                <td class="px-5 py-3.5 text-gray-700 dark:text-gray-300">{{ $product->category?->full_name ?? '—' }}</td>
                                <td class="px-5 py-3.5 text-gray-700 dark:text-gray-300">{{ $product->brand?->name ?? '—' }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] uppercase {{ $product->tier === 'prestige' ? 'bg-brand-50 dark:bg-brand-500/15 text-brand-500 dark:text-brand-400' : 'bg-blue-light-50 dark:bg-blue-light-500/15 text-blue-light-500' }}">
                                        {{ $product->tier }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-gray-800 dark:text-white/90">${{ number_format($product->base_price, 2) }}</td>
                                <td class="px-5 py-3.5 text-gray-700 dark:text-gray-300">{{ $product->stock_qty }}</td>
                                <td class="px-5 py-3.5 text-xs">{{ $product->is_customizable ? 'Enabled' : 'Locked' }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    @can('products.delete')
                                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-confirm="Delete this product?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs text-error-600 dark:text-error-500 hover:text-error-600 hover:dark:text-error-500 cursor-pointer">Delete</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-500 dark:text-gray-400">Read-only</span>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
