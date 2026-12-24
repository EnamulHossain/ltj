@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('header', 'Executive KPI Dashboard')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 [&>div]:shadow-theme-xs gap-5 mb-8">
        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-5 group">
            <div class="text-[11px] font-medium uppercase tracking-[0.14em] text-gray-500 dark:text-gray-400">Total Sales</div>
            <div class="mt-2.5 text-2xl font-bold tracking-tight tabular-nums text-brand-500 dark:text-brand-400">${{ number_format($kpis['total_sales'], 2) }}</div>
            <div class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">{{ $kpis['total_orders'] }} total orders</div>
        </div>

        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-5 group">
            <div class="text-[11px] font-medium uppercase tracking-[0.14em] text-gray-500 dark:text-gray-400">Active Every 45 Drop</div>
            <div class="mt-2.5 text-base font-semibold text-gray-800 dark:text-white/90 leading-snug">{{ $kpis['active_drop_name'] }}</div>
            <div class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                {{ $kpis['active_drop_date'] ? $kpis['active_drop_date']->format('M d, Y') : 'TBD' }}
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-5 group">
            <div class="text-[11px] font-medium uppercase tracking-[0.14em] text-gray-500 dark:text-gray-400">Pending Designs</div>
            <div class="mt-2.5 text-2xl font-bold tracking-tight tabular-nums text-warning-600 dark:text-orange-400">{{ $kpis['pending_designs'] }}</div>
            <div class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">Awaiting studio review</div>
        </div>

        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-5 group">
            <div class="text-[11px] font-medium uppercase tracking-[0.14em] text-gray-500 dark:text-gray-400">Humanity Impacts</div>
            <div class="mt-2.5 text-2xl font-bold tracking-tight tabular-nums text-success-600 dark:text-success-500">{{ $kpis['humanity_impacts'] }}</div>
            <div class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">Buy One, Give One ledger</div>
        </div>

        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-5 group">
            <div class="text-[11px] font-medium uppercase tracking-[0.14em] text-gray-500 dark:text-gray-400">Active Auctions</div>
            <div class="mt-2.5 text-2xl font-bold tracking-tight tabular-nums text-blue-light-500">{{ $kpis['active_auctions'] }}</div>
            <div class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">Commercial engine live</div>
        </div>
    </div>

    <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-semibold tracking-tight text-gray-800 dark:text-white/90">Monthly Sales</h2>
            <span class="text-xs text-gray-500 dark:text-gray-400">Paid orders, last 12 months</span>
        </div>
        <div data-admin-chart="monthly-sales" data-config='@json(['categories' => $monthlySales['categories'], 'data' => $monthlySales['data'], 'seriesName' => 'Sales'])' class="min-h-[280px]"></div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-6">
            <div class="flex items-center justify-between mb-5">
                <h2 class="font-semibold tracking-tight text-gray-800 dark:text-white/90">Recent Orders</h2>
                <span class="text-xs text-gray-500 dark:text-gray-400 px-2.5 py-0.5 rounded-full border border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-900">Latest 5</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-[11px] font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-800">
                        <tr>
                            <th class="py-2.5 pr-3">Order #</th>
                            <th class="py-2.5 pr-3">Customer</th>
                            <th class="py-2.5 pr-3">Total</th>
                            <th class="py-2.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td class="py-3.5 pr-3 font-mono text-xs text-brand-500 dark:text-brand-400">{{ $order->order_number }}</td>
                                <td class="py-3.5 pr-3 text-gray-700 dark:text-gray-300">{{ $order->user?->name ?? 'Guest' }}</td>
                                <td class="py-3.5 pr-3 font-medium tabular-nums text-gray-800 dark:text-white/90">${{ number_format($order->total_amount, 2) }}</td>
                                <td class="py-3.5">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-medium bg-success-50 dark:bg-success-500/15 ring-1 ring-inset ring-success-500/20 text-success-600 dark:text-success-500 uppercase tracking-wide">
                                        {{ $order->payment_status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-8 text-center text-gray-500 dark:text-gray-400">No orders yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-6">
            <div class="flex items-center justify-between mb-5">
                <h2 class="font-semibold tracking-tight text-gray-800 dark:text-white/90">Pending Community Designs</h2>
                @can('designs.view')
                    <a href="{{ route('admin.designs.index') }}" class="text-xs font-medium text-brand-500 dark:text-brand-400 hover:underline">Open Queue →</a>
                @endcan
            </div>
            <div class="space-y-3">
                @forelse ($pendingDesigns as $design)
                    <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-900 p-4 flex items-center justify-between gap-4 hover:border-gray-300 hover:dark:border-gray-700 transition">
                        <div class="min-w-0">
                            <div class="text-xs font-mono text-brand-500 dark:text-brand-400">{{ $design->design_code }}</div>
                            <div class="text-sm font-medium text-gray-800 dark:text-white/90 truncate mt-0.5">{{ $design->title ?: $design->baseProduct?->name }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">by {{ $design->user?->name }} · {{ $design->votes_count }} votes</div>
                        </div>
                        <span class="flex-shrink-0 px-2.5 py-1 rounded-full text-[10px] font-medium uppercase tracking-wide bg-warning-50 dark:bg-warning-500/15 ring-1 ring-inset ring-warning-500/20 text-warning-600 dark:text-orange-400">
                            Pending Review
                        </span>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-gray-500 dark:text-gray-400">No designs pending review.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
