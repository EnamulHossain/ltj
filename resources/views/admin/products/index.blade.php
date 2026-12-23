@extends('admin.layouts.app')

@section('title', 'Products')
@section('header', 'Product Catalog Management')

@section('content')
    <div x-data="{ showCreate: false }" class="space-y-6">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-400">Manage FAST and PRESTIGE SKUs across Every 45 and Legacy collections.</p>
            @can('products.create')
                <button @click="showCreate = !showCreate"
                        class="px-4 py-2 rounded-xl bg-[#C8A96E] text-slate-950 text-xs font-semibold uppercase tracking-wider hover:bg-[#d8bb84] transition cursor-pointer">
                    <span x-text="showCreate ? 'Close Form' : '+ New Product'"></span>
                </button>
            @endcan
        </div>

        @can('products.create')
        <div x-show="showCreate" x-cloak class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
            <h2 class="text-sm font-semibold text-white mb-4">Create Product</h2>
            <form method="POST" action="{{ route('admin.products.store') }}" class="grid md:grid-cols-3 gap-4">
                @csrf
                <div>
                    <label class="block text-xs text-slate-400 mb-1">SKU</label>
                    <input type="text" name="sku" required placeholder="LTJ-FAST-005"
                           class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Name</label>
                    <input type="text" name="name" required
                           class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Collection</label>
                    <select name="collection_id" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                        @foreach ($collections as $collection)
                            <option value="{{ $collection->id }}">{{ $collection->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Category</label>
                    <select name="category_id" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                        <option value="">— None —</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Brand</label>
                    <select name="brand_id" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                        <option value="">— None —</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Tier</label>
                    <select name="tier" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                        <option value="fast">FAST</option>
                        <option value="prestige">PRESTIGE</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Base Price ($)</label>
                    <input type="number" step="0.01" name="base_price" required
                           class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Stock Qty</label>
                    <input type="number" name="stock_qty" value="50" required
                           class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                </div>
                <div class="md:col-span-3 flex items-center justify-between pt-2">
                    <label class="inline-flex items-center gap-2 text-xs text-slate-300">
                        <input type="checkbox" name="is_customizable" value="1" class="rounded border-slate-600 bg-slate-950">
                        Customizable in Design Studio
                    </label>
                    <button type="submit" class="px-5 py-2 rounded-lg bg-[#C8A96E] text-slate-950 text-xs font-semibold uppercase cursor-pointer">
                        Save Product
                    </button>
                </div>
            </form>
        </div>
        @endcan

        <div class="rounded-2xl border border-slate-800 bg-slate-900 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-950/60 text-xs uppercase text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="px-5 py-3.5">SKU</th>
                            <th class="px-5 py-3.5">Product</th>
                            <th class="px-5 py-3.5">Collection</th>
                            <th class="px-5 py-3.5">Category</th>
                            <th class="px-5 py-3.5">Tier</th>
                            <th class="px-5 py-3.5">Price</th>
                            <th class="px-5 py-3.5">Stock</th>
                            <th class="px-5 py-3.5">Studio</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach ($products as $product)
                            <tr class="hover:bg-slate-800/40">
                                <td class="px-5 py-3.5 font-mono text-xs text-[#C8A96E]">{{ $product->sku }}</td>
                                <td class="px-5 py-3.5 font-medium text-white">{{ $product->name }}</td>
                                <td class="px-5 py-3.5 text-slate-300">{{ $product->collection?->name ?? '—' }}</td>
                                <td class="px-5 py-3.5 text-slate-300">{{ $product->category?->full_name ?? '—' }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] uppercase {{ $product->tier === 'prestige' ? 'bg-[#C8A96E]/20 text-[#C8A96E]' : 'bg-sky-500/15 text-sky-300' }}">
                                        {{ $product->tier }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-white">${{ number_format($product->base_price, 2) }}</td>
                                <td class="px-5 py-3.5 text-slate-300">{{ $product->stock_qty }}</td>
                                <td class="px-5 py-3.5 text-xs">{{ $product->is_customizable ? 'Enabled' : 'Locked' }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    @can('products.delete')
                                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs text-rose-400 hover:text-rose-300 cursor-pointer">Delete</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-500">Read-only</span>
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
