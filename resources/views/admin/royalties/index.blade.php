@extends('admin.layouts.app')

@section('title', 'Creator Royalties')
@section('header', 'Creator Royalty Agreements (2–3% Net Sales)')

@section('content')
    <div x-data="{ showCreate: false }" class="space-y-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5">
                <div class="text-xs uppercase tracking-wider text-slate-400">Agreements</div>
                <div class="mt-2 text-2xl font-bold text-white">{{ $summary['total'] }}</div>
            </div>
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5">
                <div class="text-xs uppercase tracking-wider text-slate-400">Active</div>
                <div class="mt-2 text-2xl font-bold text-emerald-300">{{ $summary['active'] }}</div>
            </div>
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5">
                <div class="text-xs uppercase tracking-wider text-slate-400">Draft</div>
                <div class="mt-2 text-2xl font-bold text-amber-300">{{ $summary['draft'] }}</div>
            </div>
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5">
                <div class="text-xs uppercase tracking-wider text-slate-400">Avg Royalty Rate</div>
                <div class="mt-2 text-2xl font-bold text-[#C8A96E]">{{ $summary['avg_rate'] }}%</div>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4">
            <p class="text-xs text-slate-400">Royalties are settled separately from the closed-loop LTJ Points wallet under formal commercial agreements.</p>
            @can('royalties.create')
                <button @click="showCreate = !showCreate"
                        class="px-4 py-2 rounded-xl bg-[#C8A96E] text-slate-950 text-xs font-semibold uppercase tracking-wider cursor-pointer">
                    <span x-text="showCreate ? 'Close Form' : '+ New Agreement'"></span>
                </button>
            @endcan
        </div>

        @can('royalties.create')
        <div x-show="showCreate" x-cloak class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
            <form method="POST" action="{{ route('admin.royalties.store') }}" class="grid md:grid-cols-4 gap-4 items-end">
                @csrf
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Contract Ref</label>
                    <input type="text" name="contract_ref" required placeholder="ROY-LTJ-2027-01" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Community Design</label>
                    <select name="community_design_id" required class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                        @foreach ($designs as $design)
                            <option value="{{ $design->id }}">{{ $design->design_code }} — {{ $design->title ?: 'Concept' }} ({{ $design->user?->name }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Rate (%)</label>
                    <input type="number" step="0.1" min="0.5" max="10" name="royalty_rate" value="2.5" required class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                </div>
                <div class="flex items-center gap-3">
                    <select name="status" class="flex-1 rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white">
                        <option value="draft">Draft</option>
                        <option value="active">Active</option>
                        <option value="expired">Expired</option>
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
                            <th class="px-5 py-3.5">Contract Ref</th>
                            <th class="px-5 py-3.5">Creator</th>
                            <th class="px-5 py-3.5">Design</th>
                            <th class="px-5 py-3.5">Rate</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Update</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse ($agreements as $agreement)
                            <tr>
                                <td class="px-5 py-3.5 font-mono text-xs text-[#C8A96E]">{{ $agreement->contract_ref }}</td>
                                <td class="px-5 py-3.5 text-white">{{ $agreement->user?->name }}</td>
                                <td class="px-5 py-3.5 text-slate-300">{{ $agreement->design?->design_code }} · {{ $agreement->design?->title }}</td>
                                <td class="px-5 py-3.5 text-[#C8A96E] font-semibold">{{ $agreement->royalty_rate }}%</td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] uppercase bg-slate-800 text-slate-200">{{ $agreement->status }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    @can('royalties.update')
                                        <form method="POST" action="{{ route('admin.royalties.update', $agreement) }}" class="inline-flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" step="0.1" name="royalty_rate" value="{{ $agreement->royalty_rate }}" class="w-16 rounded-lg bg-slate-950 border border-slate-700 px-2 py-1 text-xs text-white">
                                            <select name="status" class="rounded-lg bg-slate-950 border border-slate-700 px-2 py-1 text-xs text-white">
                                                @foreach (['draft', 'active', 'expired'] as $status)
                                                    <option value="{{ $status }}" @selected($agreement->status === $status)>{{ ucfirst($status) }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="px-3 py-1 rounded-lg bg-[#C8A96E] text-slate-950 text-xs font-semibold cursor-pointer">Save</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-500">Read-only</span>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">No royalty agreements yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
