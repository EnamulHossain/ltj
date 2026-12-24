@extends('admin.layouts.app')

@section('title', 'Supply & Material Bank')
@section('header', 'LTJ Supply — Factories & Central Material Bank')

@section('content')
    <div x-data="{ showFactory: false, showMaterial: false }" class="space-y-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-5">
                <div class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Factories</div>
                <div class="mt-2 text-2xl font-bold text-gray-800 dark:text-white/90">{{ $factories->count() }}</div>
            </div>
            <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-5">
                <div class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Target Allocation</div>
                <div class="mt-2 text-2xl font-bold text-brand-500 dark:text-brand-400">{{ $totalAllocation }}%</div>
            </div>
            <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-5">
                <div class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Materials</div>
                <div class="mt-2 text-2xl font-bold text-gray-800 dark:text-white/90">{{ $materials->count() }}</div>
            </div>
            <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-5">
                <div class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Low Stock (&lt;60d)</div>
                <div class="mt-2 text-2xl font-bold {{ $lowStockCount > 0 ? 'text-error-600 dark:text-error-500' : 'text-success-600 dark:text-success-500' }}">{{ $lowStockCount }}</div>
            </div>
        </div>

        <!-- Factories -->
        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-gray-800 dark:text-white/90">Global Factory Network</h2>
                @can('supply.create')
                    <button @click="showFactory = !showFactory" class="px-4 py-2 rounded-xl bg-brand-500 text-white text-xs font-semibold uppercase tracking-wider cursor-pointer">
                        <span x-text="showFactory ? 'Close' : '+ Add Factory'"></span>
                    </button>
                @endcan
            </div>

            @can('supply.create')
            <div x-show="showFactory" x-cloak class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-6">
                <form method="POST" action="{{ route('admin.supply.factories.store') }}" class="grid md:grid-cols-4 gap-4 items-end">
                    @csrf
                    <div>
                        <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Factory Name</label>
                        <input type="text" name="name" required placeholder="Dhaka Apex Knit" class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Country</label>
                        <input type="text" name="country" required placeholder="Bangladesh" class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Specialty</label>
                        <input type="text" name="specialty" required placeholder="Denim, shirts & jackets" class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="number" name="target_allocation_pct" min="0" max="100" value="50" required class="w-20 rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                        <button type="submit" class="px-4 py-2 rounded-lg bg-brand-500 text-white text-xs font-semibold uppercase cursor-pointer">Save</button>
                    </div>
                </form>
            </div>
            @endcan

            <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 dark:bg-white/3 text-xs uppercase text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-800">
                            <tr>
                                <th class="px-5 py-3">Factory</th>
                                <th class="px-5 py-3">Country</th>
                                <th class="px-5 py-3">Specialty</th>
                                <th class="px-5 py-3">Allocation</th>
                                <th class="px-5 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                            @forelse ($factories as $factory)
                                <tr>
                                    <td class="px-5 py-3 font-medium text-gray-800 dark:text-white/90">{{ $factory->name }}</td>
                                    <td class="px-5 py-3 text-gray-700 dark:text-gray-300">{{ $factory->country }}</td>
                                    <td class="px-5 py-3 text-gray-500 dark:text-gray-400 text-xs">{{ $factory->specialty }}</td>
                                    <td class="px-5 py-3 text-brand-500 dark:text-brand-400 font-semibold">{{ $factory->target_allocation_pct }}%</td>
                                    <td class="px-5 py-3 text-right">
                                        @can('supply.delete')
                                            <form method="POST" action="{{ route('admin.supply.factories.destroy', $factory) }}" data-confirm="Remove factory?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs text-error-600 dark:text-error-500 hover:text-error-600 hover:dark:text-error-500 cursor-pointer">Delete</button>
                                            </form>
                                        @else
                                            <span class="text-xs text-gray-500 dark:text-gray-400">Read-only</span>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-5 py-8 text-center text-gray-500 dark:text-gray-400">No factories registered yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Central Material Bank -->
        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-gray-800 dark:text-white/90">Central Material Bank (60–90 Day Buffer)</h2>
                @can('supply.create')
                    <button @click="showMaterial = !showMaterial" class="px-4 py-2 rounded-xl bg-brand-500 text-white text-xs font-semibold uppercase tracking-wider cursor-pointer">
                        <span x-text="showMaterial ? 'Close' : '+ Add Material'"></span>
                    </button>
                @endcan
            </div>

            @can('supply.create')
            <div x-show="showMaterial" x-cloak class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-6">
                <form method="POST" action="{{ route('admin.supply.materials.store') }}" class="grid md:grid-cols-6 gap-3 items-end">
                    @csrf
                    <input type="text" name="sku" required placeholder="MAT-COT-01" class="rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                    <input type="text" name="name" required placeholder="520gsm Cotton" class="rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                    <input type="text" name="category" value="fabric" required class="rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                    <input type="number" name="stock_days_coverage" value="75" required placeholder="Days" class="rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                    <div class="flex gap-2">
                        <input type="number" step="0.01" name="quantity_on_hand" value="1000" required class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-2 py-2 text-sm text-gray-800 dark:text-white/90">
                        <input type="text" name="unit" value="meters" required class="w-20 rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-2 py-2 text-sm text-gray-800 dark:text-white/90">
                    </div>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-brand-500 text-white text-xs font-semibold uppercase cursor-pointer">Save</button>
                </form>
            </div>
            @endcan

            <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 dark:bg-white/3 text-xs uppercase text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-800">
                            <tr>
                                <th class="px-5 py-3">SKU</th>
                                <th class="px-5 py-3">Material</th>
                                <th class="px-5 py-3">Coverage</th>
                                <th class="px-5 py-3">On Hand</th>
                                <th class="px-5 py-3 text-right">Update / Delete</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                            @forelse ($materials as $material)
                                <tr>
                                    <td class="px-5 py-3 font-mono text-xs text-brand-500 dark:text-brand-400">{{ $material->sku }}</td>
                                    <td class="px-5 py-3 text-gray-800 dark:text-white/90">{{ $material->name }}</td>
                                    <td class="px-5 py-3">
                                        <span class="px-2 py-0.5 rounded-full text-xs {{ $material->stock_days_coverage < 60 ? 'bg-error-50 dark:bg-error-500/15 text-error-600 dark:text-error-500' : 'bg-success-50 dark:bg-success-500/15 text-success-600 dark:text-success-500' }}">
                                            {{ $material->stock_days_coverage }} days
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 text-gray-700 dark:text-gray-300">{{ number_format($material->quantity_on_hand, 0) }} {{ $material->unit }}</td>
                                    <td class="px-5 py-3 text-right">
                                        @can('supply.delete')
                                            <form method="POST" action="{{ route('admin.supply.materials.destroy', $material) }}" class="inline" data-confirm="Delete material?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs text-error-600 dark:text-error-500 hover:text-error-600 hover:dark:text-error-500 cursor-pointer">Delete</button>
                                            </form>
                                        @else
                                            <span class="text-xs text-gray-500 dark:text-gray-400">Read-only</span>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-5 py-8 text-center text-gray-500 dark:text-gray-400">No materials registered yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
@endsection
