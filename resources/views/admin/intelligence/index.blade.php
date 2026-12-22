@extends('admin.layouts.app')

@section('title', 'LTJ Intelligence')
@section('header', 'LTJ Intelligence — 15-Day Sprint & Smart Fitting Analytics')

@section('content')
    @php
        $maxFunnel = max(1, $signals['rfid_interactions'], $signals['rfid_tries'], $signals['rfid_purchases']);
    @endphp
    <div class="space-y-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5">
                <div class="text-xs uppercase tracking-wider text-slate-400">Community Votes</div>
                <div class="mt-2 text-3xl font-bold text-[#C8A96E]">{{ number_format($signals['community_votes']) }}</div>
            </div>
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5">
                <div class="text-xs uppercase tracking-wider text-slate-400">Orders (Last 15d)</div>
                <div class="mt-2 text-3xl font-bold text-white">{{ number_format($signals['orders_15d']) }}</div>
                <div class="text-xs text-slate-500 mt-1">{{ $signals['paid_orders'] }} total paid</div>
            </div>
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5">
                <div class="text-xs uppercase tracking-wider text-slate-400">Designs (Last 15d)</div>
                <div class="mt-2 text-3xl font-bold text-sky-300">{{ number_format($signals['designs_15d']) }}</div>
            </div>
            <div class="rounded-2xl border border-emerald-500/30 bg-emerald-950/20 p-5">
                <div class="text-xs uppercase tracking-wider text-emerald-300">Trial-to-Purchase</div>
                <div class="mt-2 text-3xl font-bold text-emerald-200">{{ $signals['trial_to_purchase_pct'] }}%</div>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-6">
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
                <h2 class="font-semibold text-white mb-1">Anonymous RFID Fitting-Room Funnel</h2>
                <p class="text-xs text-slate-400 mb-6">Strictly anonymous aggregates — zero post-purchase customer tracking.</p>
                <div class="space-y-4">
                    @foreach ([
                        ['Interactions', $signals['rfid_interactions'], 'bg-sky-400'],
                        ['Garments Tried', $signals['rfid_tries'], 'bg-[#C8A96E]'],
                        ['Purchased', $signals['rfid_purchases'], 'bg-emerald-400'],
                    ] as [$label, $val, $barColor])
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-slate-300">{{ $label }}</span>
                                <span class="font-mono text-white">{{ number_format($val) }}</span>
                            </div>
                            <div class="h-3 rounded-full bg-slate-800 overflow-hidden">
                                <div class="h-full {{ $barColor }}" style="width: {{ min(100, round(($val / $maxFunnel) * 100)) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
                <h2 class="font-semibold text-white mb-4">Top-Voted Demand Signals</h2>
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="py-2 pr-3">Code</th>
                            <th class="py-2 pr-3">Design</th>
                            <th class="py-2 text-right">Votes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse ($topDesigns as $d)
                            <tr>
                                <td class="py-2.5 pr-3 font-mono text-xs text-[#C8A96E]">{{ $d->design_code }}</td>
                                <td class="py-2.5 pr-3 text-white">{{ $d->title ?: $d->baseProduct?->name }}</td>
                                <td class="py-2.5 text-right font-semibold text-[#C8A96E]">{{ number_format($d->votes_count) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-6 text-center text-slate-500">No design signals yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
