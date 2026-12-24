@extends('admin.layouts.app')

@section('title', 'Experience & Legacy')
@section('header', 'LTJ Experience Outlets & Legacy IP Clearance')

@section('content')
    <div x-data="{ showOutlet: false, showClearance: false }" class="space-y-8">
        <!-- Physical Outlets Section -->
        <section class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-gray-800 dark:text-white/90">Physical Experience Outlets (2027–2031)</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Target: 10 outlets across 10 countries (5 flagship + 5 partner/franchise).</p>
                </div>
                @can('experience.create')
                    <button @click="showOutlet = !showOutlet"
                            class="px-4 py-2 rounded-xl bg-brand-500 text-white text-xs font-semibold uppercase tracking-wider cursor-pointer">
                        <span x-text="showOutlet ? 'Close Form' : '+ Add Outlet'"></span>
                    </button>
                @endcan
            </div>

            @can('experience.create')
            <div x-show="showOutlet" x-cloak class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-6">
                <form method="POST" action="{{ route('admin.outlets.store') }}" class="grid md:grid-cols-5 gap-4 items-end">
                    @csrf
                    <div>
                        <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Code</label>
                        <input type="text" name="code" required placeholder="OMAN-01" class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Name</label>
                        <input type="text" name="name" required placeholder="Muscat Flagship" class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Country</label>
                        <input type="text" name="country" required placeholder="Oman" class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Type</label>
                        <select name="outlet_type" class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                            <option value="flagship">Flagship</option>
                            <option value="partner_franchise">Partner / Franchise</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="number" name="launch_year" value="2027" min="2025" max="2035" class="w-24 rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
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
                                <th class="px-5 py-3.5">Code</th>
                                <th class="px-5 py-3.5">Outlet</th>
                                <th class="px-5 py-3.5">Country</th>
                                <th class="px-5 py-3.5">Type</th>
                                <th class="px-5 py-3.5">Launch</th>
                                <th class="px-5 py-3.5">Humanity Wall</th>
                                <th class="px-5 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                            @forelse ($outlets as $outlet)
                                <tr>
                                    <td class="px-5 py-3.5 font-mono text-xs text-brand-500 dark:text-brand-400">{{ $outlet->code }}</td>
                                    <td class="px-5 py-3.5 font-medium text-gray-800 dark:text-white/90">{{ $outlet->name }}</td>
                                    <td class="px-5 py-3.5 text-gray-700 dark:text-gray-300">{{ $outlet->country }}</td>
                                    <td class="px-5 py-3.5 text-xs uppercase text-gray-700 dark:text-gray-300">{{ str_replace('_', ' ', $outlet->outlet_type) }}</td>
                                    <td class="px-5 py-3.5 text-gray-700 dark:text-gray-300">{{ $outlet->launch_year }}</td>
                                    <td class="px-5 py-3.5">
                                        <span class="px-2 py-0.5 rounded-full text-[11px] {{ $outlet->has_humanity_wall ? 'bg-success-50 dark:bg-success-500/15 text-success-600 dark:text-success-500' : 'bg-gray-100 dark:bg-white/5 text-gray-500 dark:text-gray-400' }}">
                                            {{ $outlet->has_humanity_wall ? 'Enabled' : 'No' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        @can('experience.delete')
                                            <form method="POST" action="{{ route('admin.outlets.destroy', $outlet) }}" data-confirm="Delete this outlet?">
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
                                <tr><td colspan="7" class="px-5 py-8 text-center text-gray-500 dark:text-gray-400">No outlets added yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Legacy IP & Rights Clearance Section -->
        <section class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-gray-800 dark:text-white/90">Legacy IP & Rights Clearance Gate</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Mandatory legal clearance before publishing celebrity or Jackson family heritage collections.</p>
                </div>
                @can('experience.create')
                    <button @click="showClearance = !showClearance"
                            class="px-4 py-2 rounded-xl bg-brand-500 text-white text-xs font-semibold uppercase tracking-wider cursor-pointer">
                        <span x-text="showClearance ? 'Close Form' : '+ Add Clearance'"></span>
                    </button>
                @endcan
            </div>

            @can('experience.create')
            <div x-show="showClearance" x-cloak class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-6">
                <form method="POST" action="{{ route('admin.legacy-clearances.store') }}" class="grid md:grid-cols-4 gap-4 items-end">
                    @csrf
                    <div>
                        <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Reference Code</label>
                        <input type="text" name="reference_code" required placeholder="IP-LTJ-2027-01" class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Rights Holder</label>
                        <input type="text" name="rights_holder" required placeholder="La Toya Jackson Estate" class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Collection</label>
                        <select name="collection_id" class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                            <option value="">— Optional —</option>
                            @foreach ($collections as $collection)
                                <option value="{{ $collection->id }}">{{ $collection->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-center gap-3">
                        <select name="status" class="flex-1 rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-sm text-gray-800 dark:text-white/90">
                            <option value="pending">Pending</option>
                            <option value="cleared">Cleared</option>
                            <option value="restricted">Restricted</option>
                        </select>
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
                                <th class="px-5 py-3.5">Ref Code</th>
                                <th class="px-5 py-3.5">Rights Holder</th>
                                <th class="px-5 py-3.5">Collection</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5">Cleared At</th>
                                <th class="px-5 py-3.5 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                            @forelse ($clearances as $clearance)
                                <tr>
                                    <td class="px-5 py-3.5 font-mono text-xs text-brand-500 dark:text-brand-400">{{ $clearance->reference_code }}</td>
                                    <td class="px-5 py-3.5 font-medium text-gray-800 dark:text-white/90">{{ $clearance->rights_holder }}</td>
                                    <td class="px-5 py-3.5 text-gray-700 dark:text-gray-300">{{ $clearance->collection?->name ?? '—' }}</td>
                                    <td class="px-5 py-3.5">
                                        <span class="px-2 py-0.5 rounded-full text-[11px] uppercase {{ $clearance->status === 'cleared' ? 'bg-success-50 dark:bg-success-500/15 text-success-600 dark:text-success-500' : ($clearance->status === 'restricted' ? 'bg-error-50 dark:bg-error-500/15 text-error-600 dark:text-error-500' : 'bg-warning-50 dark:bg-warning-500/15 text-warning-600 dark:text-orange-400') }}">
                                            {{ $clearance->status }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-xs text-gray-500 dark:text-gray-400">
                                        {{ $clearance->rights_cleared_at ? $clearance->rights_cleared_at->format('M d, Y') : '—' }}
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        @can('experience.update')
                                            <form method="POST" action="{{ route('admin.legacy-clearances.update', $clearance) }}" class="inline-flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status" class="rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-2 py-1 text-xs text-gray-800 dark:text-white/90">
                                                    @foreach (['pending', 'cleared', 'restricted'] as $status)
                                                        <option value="{{ $status }}" @selected($clearance->status === $status)>{{ ucfirst($status) }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="px-3 py-1 rounded-lg bg-brand-500 text-white text-xs font-semibold cursor-pointer">Update</button>
                                            </form>
                                        @else
                                            <span class="text-xs text-gray-500 dark:text-gray-400">Read-only</span>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-5 py-8 text-center text-gray-500 dark:text-gray-400">No IP clearance records yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
@endsection
