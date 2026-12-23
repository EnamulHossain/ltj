@extends('admin.layouts.app')

@section('title', 'Community Designs')
@section('header', 'Community Design Approval Queue')

@section('content')
    <div class="rounded-2xl border border-slate-800 bg-slate-900 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-950/60 text-xs uppercase text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="px-5 py-3.5">Code</th>
                        <th class="px-5 py-3.5">Design</th>
                        <th class="px-5 py-3.5">Creator</th>
                        <th class="px-5 py-3.5">Votes</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Review Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse ($designs as $design)
                        <tr>
                            <td class="px-5 py-4 font-mono text-xs text-[#C8A96E]">{{ $design->design_code }}</td>
                            <td class="px-5 py-4">
                                <div class="font-medium text-white">{{ $design->title ?: $design->baseProduct?->name }}</div>
                                <div class="text-xs text-slate-400">Base: {{ $design->baseProduct?->sku }}</div>
                                @if ($design->studio_notes)
                                    <div class="text-xs text-slate-500 mt-1 italic">{{ $design->studio_notes }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-slate-300">
                                <div>{{ $design->user?->name }}</div>
                                <div class="text-xs text-slate-500 uppercase">{{ $design->user?->membership_tier }}</div>
                            </td>
                            <td class="px-5 py-4 text-[#C8A96E] font-semibold">{{ $design->votes_count }}</td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] uppercase bg-slate-800 text-slate-200">
                                    {{ str_replace('_', ' ', $design->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                @can('designs.approve')
                                    <form method="POST" action="{{ route('admin.designs.updateStatus', $design) }}" class="inline-flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="rounded-lg bg-slate-950 border border-slate-700 px-2.5 py-1.5 text-xs text-white">
                                            @foreach (['draft', 'pending_review', 'approved', 'rejected', 'in_production'] as $status)
                                                <option value="{{ $status }}" @selected($design->status === $status)>
                                                    {{ str_replace('_', ' ', ucfirst($status)) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#C8A96E] text-slate-950 text-xs font-semibold cursor-pointer">
                                            Update
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-500">Read-only</span>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">No community designs submitted yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
