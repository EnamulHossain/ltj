@extends('admin.layouts.app')

@section('title', 'Experience & Legacy')
@section('header', 'LTJ Experience Outlets & Legacy IP Clearance')

@section('content')
    <div x-data="{ showOutlet: false, showClearance: false }" class="space-y-8">
        <!-- Physical Outlets Section -->
        <section class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-white">Physical Experience Outlets (2027–2031)</h2>
                    <p class="text-xs text-slate-400">Target: 10 outlets across 10 countries (5 flagship + 5 partner/franchise).</p>
                </div>
                @can('experience.create')
                    <button @click="showOutlet = !showOutlet"
                            class="px-4 py-2 rounded-xl bg-[#C8A96E] text-slate-950 text-xs font-semibold uppercase tracking-wider cursor-pointer">
                        <span x-text="showOutlet ? 'Close Form' : '+ Add Outlet'"></span>
                    </button>
                @endcan
            </div>

            @can('experience.create')
            <div x-show="showOutlet" x-cloak class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
                <form method="POST" action="{{ route('admin.outlets.store') }}" class="grid md:grid-cols-5 gap-4 items-end">
                    @csrf
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Code</label>
                        <input type="text" name="code" required placeholder="OMAN-01" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Name</label>
                        <input type="text" name="name" required placeholder="Muscat Flagship" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Country</label>
                        <input type="text" name="country" required placeholder="Oman" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Type</label>
                        <select name="outlet_type" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                            <option value="flagship">Flagship</option>
                            <option value="partner_franchise">Partner / Franchise</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="number" name="launch_year" value="2027" min="2025" max="2035" class="w-24 rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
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
                                <th class="px-5 py-3.5">Code</th>
                                <th class="px-5 py-3.5">Outlet</th>
                                <th class="px-5 py-3.5">Country</th>
                                <th class="px-5 py-3.5">Type</th>
                                <th class="px-5 py-3.5">Launch</th>
                                <th class="px-5 py-3.5">Humanity Wall</th>
                                <th class="px-5 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @forelse ($outlets as $outlet)
                                <tr>
                                    <td class="px-5 py-3.5 font-mono text-xs text-[#C8A96E]">{{ $outlet->code }}</td>
                                    <td class="px-5 py-3.5 font-medium text-white">{{ $outlet->name }}</td>
                                    <td class="px-5 py-3.5 text-slate-300">{{ $outlet->country }}</td>
                                    <td class="px-5 py-3.5 text-xs uppercase text-slate-300">{{ str_replace('_', ' ', $outlet->outlet_type) }}</td>
                                    <td class="px-5 py-3.5 text-slate-300">{{ $outlet->launch_year }}</td>
                                    <td class="px-5 py-3.5">
                                        <span class="px-2 py-0.5 rounded-full text-[11px] {{ $outlet->has_humanity_wall ? 'bg-emerald-500/15 text-emerald-300' : 'bg-slate-800 text-slate-400' }}">
                                            {{ $outlet->has_humanity_wall ? 'Enabled' : 'No' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        @can('experience.delete')
                                            <form method="POST" action="{{ route('admin.outlets.destroy', $outlet) }}" onsubmit="return confirm('Delete this outlet?')">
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
                                <tr><td colspan="7" class="px-5 py-8 text-center text-slate-500">No outlets added yet.</td></tr>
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
                    <h2 class="text-base font-semibold text-white">Legacy IP & Rights Clearance Gate</h2>
                    <p class="text-xs text-slate-400">Mandatory legal clearance before publishing celebrity or Jackson family heritage collections.</p>
                </div>
                @can('experience.create')
                    <button @click="showClearance = !showClearance"
                            class="px-4 py-2 rounded-xl bg-[#C8A96E] text-slate-950 text-xs font-semibold uppercase tracking-wider cursor-pointer">
                        <span x-text="showClearance ? 'Close Form' : '+ Add Clearance'"></span>
                    </button>
                @endcan
            </div>

            @can('experience.create')
            <div x-show="showClearance" x-cloak class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
                <form method="POST" action="{{ route('admin.legacy-clearances.store') }}" class="grid md:grid-cols-4 gap-4 items-end">
                    @csrf
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Reference Code</label>
                        <input type="text" name="reference_code" required placeholder="IP-LTJ-2027-01" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Rights Holder</label>
                        <input type="text" name="rights_holder" required placeholder="La Toya Jackson Estate" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Collection</label>
                        <select name="collection_id" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                            <option value="">— Optional —</option>
                            @foreach ($collections as $collection)
                                <option value="{{ $collection->id }}">{{ $collection->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-center gap-3">
                        <select name="status" class="flex-1 rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                            <option value="pending">Pending</option>
                            <option value="cleared">Cleared</option>
                            <option value="restricted">Restricted</option>
                        </select>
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
                                <th class="px-5 py-3.5">Ref Code</th>
                                <th class="px-5 py-3.5">Rights Holder</th>
                                <th class="px-5 py-3.5">Collection</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5">Cleared At</th>
                                <th class="px-5 py-3.5 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @forelse ($clearances as $clearance)
                                <tr>
                                    <td class="px-5 py-3.5 font-mono text-xs text-[#C8A96E]">{{ $clearance->reference_code }}</td>
                                    <td class="px-5 py-3.5 font-medium text-white">{{ $clearance->rights_holder }}</td>
                                    <td class="px-5 py-3.5 text-slate-300">{{ $clearance->collection?->name ?? '—' }}</td>
                                    <td class="px-5 py-3.5">
                                        <span class="px-2 py-0.5 rounded-full text-[11px] uppercase {{ $clearance->status === 'cleared' ? 'bg-emerald-500/15 text-emerald-300' : ($clearance->status === 'restricted' ? 'bg-rose-500/15 text-rose-300' : 'bg-amber-500/15 text-amber-300') }}">
                                            {{ $clearance->status }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-xs text-slate-400">
                                        {{ $clearance->rights_cleared_at ? $clearance->rights_cleared_at->format('M d, Y') : '—' }}
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        @can('experience.update')
                                            <form method="POST" action="{{ route('admin.legacy-clearances.update', $clearance) }}" class="inline-flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status" class="rounded-lg bg-slate-950 border border-slate-700 px-2 py-1 text-xs text-white">
                                                    @foreach (['pending', 'cleared', 'restricted'] as $status)
                                                        <option value="{{ $status }}" @selected($clearance->status === $status)>{{ ucfirst($status) }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="px-3 py-1 rounded-lg bg-[#C8A96E] text-slate-950 text-xs font-semibold cursor-pointer">Update</button>
                                            </form>
                                        @else
                                            <span class="text-xs text-slate-500">Read-only</span>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">No IP clearance records yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
@endsection
