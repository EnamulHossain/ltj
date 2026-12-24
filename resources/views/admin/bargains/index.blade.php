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
                        <th class="px-5 py-3.5">Offered</th>
                        <th class="px-5 py-3.5">Min Price</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse ($offers as $offer)
                        <tr>
                            <td class="px-5 py-4">
                                <div class="font-medium text-gray-800 dark:text-white/90">{{ $offer->product?->name }}</div>
                                <div class="text-xs font-mono text-brand-500 dark:text-brand-400">{{ $offer->product?->sku }}</div>
                            </td>
                            <td class="px-5 py-4 text-gray-700 dark:text-gray-300">{{ $offer->user?->name }}</td>
                            <td class="px-5 py-4 text-gray-800 dark:text-white/90 font-semibold">${{ number_format($offer->offered_price, 2) }}</td>
                            <td class="px-5 py-4 text-gray-500 dark:text-gray-400">${{ number_format($offer->product?->min_bargain_price ?? 0, 2) }}</td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] uppercase bg-gray-100 dark:bg-white/5 text-gray-800 dark:text-white/90">
                                    {{ $offer->status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                @can('bargains.update')
                                    <form method="POST" action="{{ route('admin.bargains.update', $offer) }}" class="inline-flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" step="0.01" name="counter_price" value="{{ $offer->counter_price }}" placeholder="Counter $"
                                               class="w-24 rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-2.5 py-1.5 text-xs text-gray-800 dark:text-white/90">
                                        <select name="status" class="rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-2.5 py-1.5 text-xs text-gray-800 dark:text-white/90">
                                            @foreach (['pending', 'countered', 'accepted', 'rejected', 'expired'] as $status)
                                                <option value="{{ $status }}" @selected($offer->status === $status)>{{ ucfirst($status) }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-brand-500 text-white text-xs font-semibold cursor-pointer">Save</button>
                                    </form>
                                @else
                                    <span class="text-xs text-gray-500 dark:text-gray-400">Read-only</span>
                                @endcan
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
