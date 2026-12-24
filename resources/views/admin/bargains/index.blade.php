@extends('admin.layouts.app')

@section('title', 'Bargain Offers')
@section('header', 'Bargain Engine — Offer Queue')

@section('content')
    <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 dark:bg-white/3 text-xs uppercase text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-800">
                    <tr>
                        <th class="px-5 py-3.5">Product</th>
                        <th class="px-5 py-3.5">Customer</th>
                        <th class="px-5 py-3.5">Offer</th>
                        <th class="px-5 py-3.5">Max 10% Floor</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Seller Decision</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse ($offers as $offer)
                        <tr>
                            <td class="px-5 py-4">
                                <div class="font-medium text-gray-800 dark:text-white/90">{{ $offer->product?->name }}</div>
                                <div class="text-xs font-mono text-brand-500 dark:text-brand-400">
                                    {{ $offer->product?->sku }} · List ${{ number_format($offer->product?->base_price ?? 0, 2) }}
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="text-gray-800 dark:text-white/90">{{ $offer->user?->name }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">Attempt #{{ $offer->attempts }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="text-gray-800 dark:text-white/90 font-semibold">${{ number_format($offer->offered_price, 2) }}</div>
                                @if ($offer->discount_pct !== null)
                                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ $offer->discount_pct }}% off</div>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-gray-500 dark:text-gray-400">
                                ${{ number_format($offer->floor_price ?? $offer->product?->min_bargain_price ?? 0, 2) }}
                            </td>
                            <td class="px-5 py-4">
                                @php
                                    $badge = match ($offer->status) {
                                        'accepted' => 'bg-success-50 dark:bg-success-500/15 text-success-600 dark:text-success-500',
                                        'rejected' => 'bg-error-50 dark:bg-error-500/15 text-error-600 dark:text-error-500',
                                        'countered' => 'bg-warning-50 dark:bg-warning-500/15 text-warning-600 dark:text-orange-400',
                                        default => 'bg-gray-100 dark:bg-white/5 text-gray-800 dark:text-white/90',
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-[11px] uppercase {{ $badge }}">
                                    {{ $offer->status }}
                                </span>
                                @if ($offer->redeemed_at)
                                    <span class="ml-1 px-2 py-0.5 rounded-full text-[10px] uppercase bg-brand-50 dark:bg-brand-500/15 text-brand-500">Redeemed</span>
                                @endif
                                @if ($offer->counter_price)
                                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">Counter: ${{ number_format($offer->counter_price, 2) }}</div>
                                @endif
                                @if ($offer->rejection_reason)
                                    <div class="text-xs text-error-600 dark:text-error-500 mt-1">{{ $offer->rejection_reason }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                @if ($offer->redeemed_at)
                                    <span class="text-xs text-gray-500 dark:text-gray-400">Checked out</span>
                                @else
                                    @can('bargains.update')
                                        <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                            <form method="POST" action="{{ route('admin.bargains.update', $offer) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="accepted">
                                                <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-success-500 text-white text-xs font-semibold hover:bg-success-600 cursor-pointer">
                                                    Accept
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('admin.bargains.update', $offer) }}" class="inline-flex items-center gap-1.5">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="rejected">
                                                <input type="text" name="rejection_reason" value="{{ $offer->rejection_reason }}" placeholder="Note (optional)"
                                                       class="w-28 rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-2 py-1.5 text-xs text-gray-800 dark:text-white/90">
                                                <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-error-500 text-white text-xs font-semibold hover:bg-error-600 cursor-pointer">
                                                    Reject
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('admin.bargains.update', $offer) }}" class="inline-flex items-center gap-1.5">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="countered">
                                                <input type="number" step="0.01" min="0.01" name="counter_price" value="{{ $offer->counter_price }}" placeholder="Counter $" required
                                                       class="w-24 rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-2 py-1.5 text-xs text-gray-800 dark:text-white/90">
                                                <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-brand-500 text-white text-xs font-semibold hover:bg-brand-600 cursor-pointer">
                                                    Counter
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-xs text-gray-500 dark:text-gray-400">Read-only</span>
                                    @endcan
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-gray-500 dark:text-gray-400">No bargain offers yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
