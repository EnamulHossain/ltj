@extends('admin.layouts.app')

@section('title', 'Every 45 Pipeline')
@section('header', 'Every 45 — 9-Stage Manufacturing Pipeline (Day 3 → Day 60)')

@section('content')
    <div class="space-y-6">
        @foreach ($collections as $item)
            @php
                $collection = $item['collection'];
                $stages = $item['stages'];
                $progress = $item['progress'];
            @endphp
            <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-6 space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="text-[10px] uppercase tracking-widest text-brand-500 dark:text-brand-400">{{ str_replace('_', ' ', $collection->type) }}</span>
                        <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ $collection->name }}</h2>
                    </div>

                    @if ($stages->isEmpty())
                        @can('pipeline.update')
                            <form method="POST" action="{{ route('admin.pipeline.initialize', $collection) }}">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-xl bg-brand-500 text-white text-xs font-semibold uppercase tracking-wider cursor-pointer">
                                    Initialize 9-Stage Pipeline
                                </button>
                            </form>
                        @endcan
                    @else
                        <div class="text-right">
                            <div class="text-xs text-gray-500 dark:text-gray-400">Pipeline Progress</div>
                            <div class="text-lg font-bold text-brand-500 dark:text-brand-400">{{ $progress }}%</div>
                        </div>
                    @endif
                </div>

                @if ($stages->isNotEmpty())
                    <div class="w-full h-2 rounded-full bg-gray-100 dark:bg-white/5 overflow-hidden">
                        <div class="h-full bg-brand-500 transition-all" style="width: {{ $progress }}%"></div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="text-xs uppercase text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-800">
                                <tr>
                                    <th class="py-2 pr-3">#</th>
                                    <th class="py-2 pr-3">Stage</th>
                                    <th class="py-2 pr-3">Target</th>
                                    <th class="py-2 pr-3">Status</th>
                                    <th class="py-2 text-right">Update</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                                @foreach ($stages as $stage)
                                    <tr>
                                        <td class="py-3 pr-3 font-mono text-xs text-gray-500 dark:text-gray-400">{{ $stage->stage_order }}</td>
                                        <td class="py-3 pr-3 font-medium text-gray-800 dark:text-white/90">{{ $stage->stage_name }}</td>
                                        <td class="py-3 pr-3 font-mono text-xs text-brand-500 dark:text-brand-400">Day {{ $stage->target_day }}</td>
                                        <td class="py-3 pr-3">
                                            <span class="px-2 py-0.5 rounded-full text-[11px] uppercase {{ $stage->status === 'completed' ? 'bg-success-50 dark:bg-success-500/15 text-success-600 dark:text-success-500' : ($stage->status === 'in_progress' ? 'bg-warning-50 dark:bg-warning-500/15 text-warning-600 dark:text-orange-400' : 'bg-gray-100 dark:bg-white/5 text-gray-700 dark:text-gray-300') }}">
                                                {{ str_replace('_', ' ', $stage->status) }}
                                            </span>
                                        </td>
                                        <td class="py-3 text-right">
                                            @can('pipeline.update')
                                                <form method="POST" action="{{ route('admin.pipeline.updateStage', $stage) }}" class="inline-flex items-center gap-2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="status" class="rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-2 py-1 text-xs text-gray-800 dark:text-white/90">
                                                        @foreach (['pending', 'in_progress', 'completed'] as $st)
                                                            <option value="{{ $st }}" @selected($stage->status === $st)>{{ str_replace('_', ' ', ucfirst($st)) }}</option>
                                                        @endforeach
                                                    </select>
                                                    <button type="submit" class="px-3 py-1 rounded-lg bg-brand-500 text-white text-xs font-semibold cursor-pointer">Save</button>
                                                </form>
                                            @else
                                                <span class="text-xs text-gray-500 dark:text-gray-400">Read-only</span>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
@endsection
