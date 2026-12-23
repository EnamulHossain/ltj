@extends('admin.layouts.app')

@section('title', 'Supply & Material Bank')
@section('header', 'LTJ Supply — Factories & Central Material Bank')

@section('content')
    <div x-data="{ showFactory: false, showMaterial: false }" class="space-y-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5">
                <div class="text-xs uppercase tracking-wider text-slate-400">Factories</div>
                <div class="mt-2 text-2xl font-bold text-white">{{ $factories->count() }}</div>
            </div>
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5">
                <div class="text-xs uppercase tracking-wider text-slate-400">Target Allocation</div>
                <div class="mt-2 text-2xl font-bold text-[#C8A96E]">{{ $totalAllocation }}%</div>
            </div>
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5">
                <div class="text-xs uppercase tracking-wider text-slate-400">Materials</div>
                <div class="mt-2 text-2xl font-bold text-white">{{ $materials->count() }}</div>
            </div>
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5">
                <div class="text-xs uppercase tracking-wider text-slate-400">Low Stock (&lt;60d)</div>
                <div class="mt-2 text-2xl font-bold {{ $lowStockCount > 0 ? 'text-rose-400' : 'text-emerald-300' }}">{{ $lowStockCount }}</div>
            </div>
        </div>

        <!-- Factories -->
        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-white">Global Factory Network</h2>
                @can('supply.create')
                    <button @click="showFactory = !showFactory" class="px-4 py-2 rounded-xl bg-[#C8A96E] text-slate-950 text-xs font-semibold uppercase tracking-wider cursor-pointer">
                        <span x-text="showFactory ? 'Close' : '+ Add Factory'"></span>
                    </button>
                @endcan
            </div>

            @can('supply.create')
            <div x-show="showFactory" x-cloak class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
                <form method="POST" action="{{ route('admin.supply.factories.store') }}" class="grid md:grid-cols-4 gap-4 items-end">
                    @csrf
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Factory Name</label>
                        <input type="text" name="name" required placeholder="Dhaka Apex Knit" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Country</label>
                        <input type="text" name="country" required placeholder="Bangladesh" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Specialty</label>
                        <input type="text" name="specialty" required placeholder="Denim, shirts & jackets" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="number" name="target_allocation_pct" min="0" max="100" value="50" required class="w-20 rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#C8A96E] text-slate-950 text-xs font-semibold uppercase cursor-pointer">Save</button>
                    </div>
                </form>
            </div>
            @endcan

            <div class="rounded-2xl border border-slate-800 bg-slate-900 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-950/60 text-xs uppercase text-slate-400 border-b border-slate-800">
                            <tr>
                                <th class="px-5 py-3">Factory</th>
                                <th class="px-5 py-3">Country</th>
                                <th class="px-5 py-3">Specialty</th>
                                <th class="px-5 py-3">Allocation</th>
                                <th class="px-5 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @forelse ($factories as $factory)
                                <tr>
                                    <td class="px-5 py-3 font-medium text-white">{{ $factory->name }}</td>
                                    <td class="px-5 py-3 text-slate-300">{{ $factory->country }}</td>
                                    <td class="px-5 py-3 text-slate-400 text-xs">{{ $factory->specialty }}</td>
                                    <td class="px-5 py-3 text-[#C8A96E] font-semibold">{{ $factory->target_allocation_pct }}%</td>
                                    <td class="px-5 py-3 text-right">
                                        @can('supply.delete')
                                            <form method="POST" action="{{ route('admin.supply.factories.destroy', $factory) }}" onsubmit="return confirm('Remove factory?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs text-rose-400 hover:text-rose-300 cursor-pointer">Delete</button>
                                            </form>
                                        @else
                                            <span class="text-xs text-slate-500">Read-only</span>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">No factories registered yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Central Material Bank -->
        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-white">Central Material Bank (60–90 Day Buffer)</h2>
                @can('supply.create')
                    <button @click="showMaterial = !showMaterial" class="px-4 py-2 rounded-xl bg-[#C8A96E] text-slate-950 text-xs font-semibold uppercase tracking-wider cursor-pointer">
                        <span x-text="showMaterial ? 'Close' : '+ Add Material'"></span>
                    </button>
                @endcan
            </div>

            @can('supply.create')
            <div x-show="showMaterial" x-cloak class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
                <form method="POST" action="{{ route('admin.supply.materials.store') }}" class="grid md:grid-cols-6 gap-3 items-end">
                    @csrf
                    <input type="text" name="sku" required placeholder="MAT-COT-01" class="rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                    <input type="text" name="name" required placeholder="520gsm Cotton" class="rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                    <input type="text" name="category" value="fabric" required class="rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                    <input type="number" name="stock_days_coverage" value="75" required placeholder="Days" class="rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                    <div class="flex gap-2">
                        <input type="number" step="0.01" name="quantity_on_hand" value="1000" required class="w-full rounded-lg bg-slate-950 border border-slate-700 px-2 py-2 text-sm text-white">
                        <input type="text" name="unit" value="meters" required class="w-20 rounded-lg bg-slate-950 border border-slate-700 px-2 py-2 text-sm text-white">
                    </div>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-[#C8A96E] text-slate-950 text-xs font-semibold uppercase cursor-pointer">Save</button>
                </form>
            </div>
            @endcan

            <div class="rounded-2xl border border-slate-800 bg-slate-900 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-950/60 text-xs uppercase text-slate-400 border-b border-slate-800">
                            <tr>
                                <th class="px-5 py-3">SKU</th>
                                <th class="px-5 py-3">Material</th>
                                <th class="px-5 py-3">Coverage</th>
                                <th class="px-5 py-3">On Hand</th>
                                <th class="px-5 py-3 text-right">Update / Delete</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @forelse ($materials as $material)
                                <tr>
                                    <td class="px-5 py-3 font-mono text-xs text-[#C8A96E]">{{ $material->sku }}</td>
                                    <td class="px-5 py-3 text-white">{{ $material->name }}</td>
                                    <td class="px-5 py-3">
                                        <span class="px-2 py-0.5 rounded-full text-xs {{ $material->stock_days_coverage < 60 ? 'bg-rose-500/20 text-rose-300' : 'bg-emerald-500/20 text-emerald-300' }}">
                                            {{ $material->stock_days_coverage }} days
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 text-slate-300">{{ number_format($material->quantity_on_hand, 0) }} {{ $material->unit }}</td>
                                    <td class="px-5 py-3 text-right">
                                        @can('supply.delete')
                                            <form method="POST" action="{{ route('admin.supply.materials.destroy', $material) }}" class="inline" onsubmit="return confirm('Delete material?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs text-rose-400 hover:text-rose-300 cursor-pointer">Delete</button>
                                            </form>
                                        @else
                                            <span class="text-xs text-slate-500">Read-only</span>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">No materials registered yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
@endsection
