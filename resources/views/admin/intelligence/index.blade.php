@extends('admin.layouts.app')

@section('title', 'LTJ Intelligence')
@section('header', 'LTJ Intelligence — 15-Day Sprint & Smart Fitting Analytics')

@section('content')
    @php
        $maxFunnel = max(1, $signals['rfid_interactions'], $signals['rfid_tries'], $signals['rfid_purchases']);
    @endphp
    <div class="space-y-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-5">
                <div class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Community Votes</div>
                <div class="mt-2 text-3xl font-bold text-brand-500 dark:text-brand-400">{{ number_format($signals['community_votes']) }}</div>
            </div>
            <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-5">
                <div class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Orders (Last 15d)</div>
                <div class="mt-2 text-3xl font-bold text-gray-800 dark:text-white/90">{{ number_format($signals['orders_15d']) }}</div>
                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $signals['paid_orders'] }} total paid</div>
            </div>
            <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-5">
                <div class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Designs (Last 15d)</div>
                <div class="mt-2 text-3xl font-bold text-blue-light-500">{{ number_format($signals['designs_15d']) }}</div>
            </div>
            <div class="rounded-2xl border border-success-200 dark:border-success-500/30 bg-success-50 dark:bg-success-500/15 p-5">
                <div class="text-xs uppercase tracking-wider text-success-600 dark:text-success-500">Trial-to-Purchase</div>
                <div class="mt-2 text-3xl font-bold text-success-600 dark:text-success-500">{{ $signals['trial_to_purchase_pct'] }}%</div>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-6">
            <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-6">
                <h2 class="font-semibold text-gray-800 dark:text-white/90 mb-1">Anonymous RFID Fitting-Room Funnel</h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mb-6">Strictly anonymous aggregates — zero post-purchase customer tracking.</p>
                <div class="space-y-4">
                    @foreach ([
                        ['Interactions', $signals['rfid_interactions'], 'bg-blue-light-400'],
                        ['Garments Tried', $signals['rfid_tries'], 'bg-brand-500'],
                        ['Purchased', $signals['rfid_purchases'], 'bg-success-400'],
                    ] as [$label, $val, $barColor])
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-gray-700 dark:text-gray-300">{{ $label }}</span>
                                <span class="font-mono text-gray-800 dark:text-white/90">{{ number_format($val) }}</span>
                            </div>
                            <div class="h-3 rounded-full bg-gray-100 dark:bg-white/5 overflow-hidden">
                                <div class="h-full {{ $barColor }}" style="width: {{ min(100, round(($val / $maxFunnel) * 100)) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-6">
                <h2 class="font-semibold text-gray-800 dark:text-white/90 mb-4">Top-Voted Demand Signals</h2>
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-800">
                        <tr>
                            <th class="py-2 pr-3">Code</th>
                            <th class="py-2 pr-3">Design</th>
                            <th class="py-2 text-right">Votes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @forelse ($topDesigns as $d)
                            <tr>
                                <td class="py-2.5 pr-3 font-mono text-xs text-brand-500 dark:text-brand-400">{{ $d->design_code }}</td>
                                <td class="py-2.5 pr-3 text-gray-800 dark:text-white/90">{{ $d->title ?: $d->baseProduct?->name }}</td>
                                <td class="py-2.5 text-right font-semibold text-brand-500 dark:text-brand-400">{{ number_format($d->votes_count) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-6 text-center text-gray-500 dark:text-gray-400">No design signals yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
