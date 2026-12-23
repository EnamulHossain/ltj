@extends('admin.layouts.app')

@section('title', 'Bargain Offers')
@section('header', 'Bargain Engine — Offer Queue')

@section('content')
    <div class="rounded-2xl border border-slate-800 bg-slate-900 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-950/60 text-xs uppercase text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="px-5 py-3.5">Product</th>
                        <th class="px-5 py-3.5">Customer</th>
                        <th class="px-5 py-3.5">Offered</th>
                        <th class="px-5 py-3.5">Min Price</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse ($offers as $offer)
                        <tr>
                            <td class="px-5 py-4">
                                <div class="font-medium text-white">{{ $offer->product?->name }}</div>
                                <div class="text-xs font-mono text-[#C8A96E]">{{ $offer->product?->sku }}</div>
                            </td>
                            <td class="px-5 py-4 text-slate-300">{{ $offer->user?->name }}</td>
                            <td class="px-5 py-4 text-white font-semibold">${{ number_format($offer->offered_price, 2) }}</td>
                            <td class="px-5 py-4 text-slate-400">${{ number_format($offer->product?->min_bargain_price ?? 0, 2) }}</td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] uppercase bg-slate-800 text-slate-200">
                                    {{ $offer->status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                @can('bargains.update')
                                    <form method="POST" action="{{ route('admin.bargains.update', $offer) }}" class="inline-flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" step="0.01" name="counter_price" value="{{ $offer->counter_price }}" placeholder="Counter $"
                                               class="w-24 rounded-lg bg-slate-950 border border-slate-700 px-2.5 py-1.5 text-xs text-white">
                                        <select name="status" class="rounded-lg bg-slate-950 border border-slate-700 px-2.5 py-1.5 text-xs text-white">
                                            @foreach (['pending', 'countered', 'accepted', 'rejected', 'expired'] as $status)
                                                <option value="{{ $status }}" @selected($offer->status === $status)>{{ ucfirst($status) }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#C8A96E] text-slate-950 text-xs font-semibold cursor-pointer">Save</button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-500">Read-only</span>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">No bargain offers yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
