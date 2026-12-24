@extends('admin.layouts.app')

@section('title', 'Humanity Tracker')
@section('header', 'Buy One, Give One — Humanity Impact Tracker')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div class="text-xs text-gray-500 dark:text-gray-400">
            Ring-fenced B1G1 budget · Beneficiary privacy enforced (no photos or PII stored).
        </div>
        @can('humanity.export')
            <a href="{{ route('admin.humanity.export') }}"
               class="px-4 py-2 rounded-xl bg-success-500 text-white text-xs font-semibold uppercase tracking-wider hover:bg-success-400 transition">
                Export Audit CSV
            </a>
        @endcan
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="rounded-xl border border-success-200 dark:border-success-500/30 bg-success-50 dark:bg-success-500/15 p-4">
            <div class="text-xs uppercase tracking-wider text-success-600 dark:text-success-500">Fund Allocated</div>
            <div class="mt-1 text-2xl font-bold text-gray-800 dark:text-white/90">${{ number_format($fundTotals['allocated'], 2) }}</div>
        </div>
        <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-4">
            <div class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Procured</div>
            <div class="mt-1 text-2xl font-bold text-brand-500 dark:text-brand-400">${{ number_format($fundTotals['procured'], 2) }}</div>
        </div>
        <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-4">
            <div class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Distributed</div>
            <div class="mt-1 text-2xl font-bold text-blue-light-500">${{ number_format($fundTotals['distributed'], 2) }}</div>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        @foreach ($summary as $stage => $count)
            <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-4">
                <div class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ $stage }}</div>
                <div class="mt-1 text-2xl font-bold {{ $stage === 'verified' ? 'text-success-600 dark:text-success-500' : 'text-gray-800 dark:text-white/90' }}">{{ $count }}</div>
            </div>
        @endforeach
    </div>

    <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 dark:bg-white/3 text-xs uppercase text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-800">
                    <tr>
                        <th class="px-5 py-3.5">Contribution Code</th>
                        <th class="px-5 py-3.5">Item Category</th>
                        <th class="px-5 py-3.5">Partner / Territory</th>
                        <th class="px-5 py-3.5">Member</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Update</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse ($impacts as $impact)
                        <tr>
                            <td class="px-5 py-4 font-mono text-xs text-success-600 dark:text-success-500">{{ $impact->contribution_code }}</td>
                            <td class="px-5 py-4 font-medium text-gray-800 dark:text-white/90">{{ $impact->donated_item_category }}</td>
                            <td class="px-5 py-4 text-gray-700 dark:text-gray-300">
                                <div>{{ $impact->partner_name }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ $impact->territory }}</div>
                            </td>
                            <td class="px-5 py-4 text-gray-700 dark:text-gray-300">{{ $impact->user?->name }}</td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] uppercase {{ $impact->status === 'verified' ? 'bg-success-50 dark:bg-success-500/15 text-success-600 dark:text-success-500' : 'bg-gray-100 dark:bg-white/5 text-gray-800 dark:text-white/90' }}">
                                    {{ $impact->status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                @can('humanity.update')
                                    <form method="POST" action="{{ route('admin.humanity.updateStatus', $impact) }}" class="inline-flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-2.5 py-1.5 text-xs text-gray-800 dark:text-white/90">
                                            @foreach (['allocated', 'procured', 'distributed', 'verified'] as $status)
                                                <option value="{{ $status }}" @selected($impact->status === $status)>
                                                    {{ ucfirst($status) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-success-500 text-white text-xs font-semibold cursor-pointer">
                                            Save
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-gray-500 dark:text-gray-400">Read-only</span>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-gray-500 dark:text-gray-400">No humanity impact entries yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
