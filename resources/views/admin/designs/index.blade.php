@extends('admin.layouts.app')

@section('title', 'Community Designs')
@section('header', 'Community Design Approval Queue')

@section('content')
    <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 dark:bg-white/3 text-xs uppercase text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-800">
                    <tr>
                        <th class="px-5 py-3.5">Code</th>
                        <th class="px-5 py-3.5">Design</th>
                        <th class="px-5 py-3.5">Creator</th>
                        <th class="px-5 py-3.5">Votes</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Review Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse ($designs as $design)
                        <tr>
                            <td class="px-5 py-4 font-mono text-xs text-brand-500 dark:text-brand-400">{{ $design->design_code }}</td>
                            <td class="px-5 py-4">
                                <div class="font-medium text-gray-800 dark:text-white/90">{{ $design->title ?: $design->baseProduct?->name }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">Base: {{ $design->baseProduct?->sku }}</div>
                                @if ($design->studio_notes)
                                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1 italic">{{ $design->studio_notes }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-gray-700 dark:text-gray-300">
                                <div>{{ $design->user?->name }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400 uppercase">{{ $design->user?->membership_tier }}</div>
                            </td>
                            <td class="px-5 py-4 text-brand-500 dark:text-brand-400 font-semibold">{{ $design->votes_count }}</td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] uppercase bg-gray-100 dark:bg-white/5 text-gray-800 dark:text-white/90">
                                    {{ str_replace('_', ' ', $design->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                @can('designs.approve')
                                    <form method="POST" action="{{ route('admin.designs.updateStatus', $design) }}" class="inline-flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-2.5 py-1.5 text-xs text-gray-800 dark:text-white/90">
                                            @foreach (['draft', 'pending_review', 'approved', 'rejected', 'in_production'] as $status)
                                                <option value="{{ $status }}" @selected($design->status === $status)>
                                                    {{ str_replace('_', ' ', ucfirst($status)) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-brand-500 text-white text-xs font-semibold cursor-pointer">
                                            Update
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-gray-500 dark:text-gray-400">Read-only</span>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-gray-500 dark:text-gray-400">No community designs submitted yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
