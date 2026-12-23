@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('header', 'Executive KPI Dashboard')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-5 mb-8">
        <div class="relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-5 group">
            <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-[#D4B475]/60 to-transparent"></div>
            <div class="text-[11px] font-medium uppercase tracking-[0.14em] text-slate-400">Total Sales</div>
            <div class="mt-2.5 text-2xl font-bold tracking-tight tabular-nums text-[#C8A96E]">${{ number_format($kpis['total_sales'], 2) }}</div>
            <div class="mt-1.5 text-xs text-slate-500">{{ $kpis['total_orders'] }} total orders</div>
        </div>

        <div class="relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-5 group">
            <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-slate-400/40 to-transparent"></div>
            <div class="text-[11px] font-medium uppercase tracking-[0.14em] text-slate-400">Active Every 45 Drop</div>
            <div class="mt-2.5 text-base font-semibold text-white leading-snug">{{ $kpis['active_drop_name'] }}</div>
            <div class="mt-1.5 text-xs text-slate-500">
                {{ $kpis['active_drop_date'] ? $kpis['active_drop_date']->format('M d, Y') : 'TBD' }}
            </div>
        </div>

        <div class="relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-5 group">
            <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-amber-400/50 to-transparent"></div>
            <div class="text-[11px] font-medium uppercase tracking-[0.14em] text-slate-400">Pending Designs</div>
            <div class="mt-2.5 text-2xl font-bold tracking-tight tabular-nums text-amber-300">{{ $kpis['pending_designs'] }}</div>
            <div class="mt-1.5 text-xs text-slate-500">Awaiting studio review</div>
        </div>

        <div class="relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-5 group">
            <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-emerald-400/50 to-transparent"></div>
            <div class="text-[11px] font-medium uppercase tracking-[0.14em] text-slate-400">Humanity Impacts</div>
            <div class="mt-2.5 text-2xl font-bold tracking-tight tabular-nums text-emerald-300">{{ $kpis['humanity_impacts'] }}</div>
            <div class="mt-1.5 text-xs text-slate-500">Buy One, Give One ledger</div>
        </div>

        <div class="relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-5 group">
            <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-sky-400/50 to-transparent"></div>
            <div class="text-[11px] font-medium uppercase tracking-[0.14em] text-slate-400">Active Auctions</div>
            <div class="mt-2.5 text-2xl font-bold tracking-tight tabular-nums text-sky-300">{{ $kpis['active_auctions'] }}</div>
            <div class="mt-1.5 text-xs text-slate-500">Commercial engine live</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
            <div class="flex items-center justify-between mb-5">
                <h2 class="font-semibold tracking-tight text-white">Recent Orders</h2>
                <span class="text-xs text-slate-400 px-2.5 py-0.5 rounded-full border border-slate-800 bg-slate-950">Latest 5</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-[11px] font-medium uppercase tracking-wider text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="py-2.5 pr-3">Order #</th>
                            <th class="py-2.5 pr-3">Customer</th>
                            <th class="py-2.5 pr-3">Total</th>
                            <th class="py-2.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/70">
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td class="py-3.5 pr-3 font-mono text-xs text-[#C8A96E]">{{ $order->order_number }}</td>
                                <td class="py-3.5 pr-3 text-slate-300">{{ $order->user?->name ?? 'Guest' }}</td>
                                <td class="py-3.5 pr-3 font-medium tabular-nums text-white">${{ number_format($order->total_amount, 2) }}</td>
                                <td class="py-3.5">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-medium bg-emerald-500/12 ring-1 ring-inset ring-emerald-500/25 text-emerald-300 uppercase tracking-wide">
                                        {{ $order->payment_status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-8 text-center text-slate-500">No orders yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
            <div class="flex items-center justify-between mb-5">
                <h2 class="font-semibold tracking-tight text-white">Pending Community Designs</h2>
                <a href="{{ route('admin.designs.index') }}" class="text-xs font-medium text-[#C8A96E] hover:underline">Open Queue →</a>
            </div>
            <div class="space-y-3">
                @forelse ($pendingDesigns as $design)
                    <div class="rounded-xl border border-slate-800 bg-slate-950 p-4 flex items-center justify-between gap-4 hover:border-slate-700 transition">
                        <div class="min-w-0">
                            <div class="text-xs font-mono text-[#C8A96E]">{{ $design->design_code }}</div>
                            <div class="text-sm font-medium text-white truncate mt-0.5">{{ $design->title ?: $design->baseProduct?->name }}</div>
                            <div class="text-xs text-slate-400 mt-0.5">by {{ $design->user?->name }} · {{ $design->votes_count }} votes</div>
                        </div>
                        <span class="flex-shrink-0 px-2.5 py-1 rounded-full text-[10px] font-medium uppercase tracking-wide bg-amber-500/12 ring-1 ring-inset ring-amber-500/25 text-amber-300">
                            Pending Review
                        </span>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-slate-500">No designs pending review.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
