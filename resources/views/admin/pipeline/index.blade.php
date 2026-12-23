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
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="text-[10px] uppercase tracking-widest text-[#C8A96E]">{{ str_replace('_', ' ', $collection->type) }}</span>
                        <h2 class="text-lg font-semibold text-white">{{ $collection->name }}</h2>
                    </div>

                    @if ($stages->isEmpty())
                        @can('pipeline.update')
                            <form method="POST" action="{{ route('admin.pipeline.initialize', $collection) }}">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-xl bg-[#C8A96E] text-slate-950 text-xs font-semibold uppercase tracking-wider cursor-pointer">
                                    Initialize 9-Stage Pipeline
                                </button>
                            </form>
                        @endcan
                    @else
                        <div class="text-right">
                            <div class="text-xs text-slate-400">Pipeline Progress</div>
                            <div class="text-lg font-bold text-[#C8A96E]">{{ $progress }}%</div>
                        </div>
                    @endif
                </div>

                @if ($stages->isNotEmpty())
                    <div class="w-full h-2 rounded-full bg-slate-800 overflow-hidden">
                        <div class="h-full bg-[#C8A96E] transition-all" style="width: {{ $progress }}%"></div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="text-xs uppercase text-slate-400 border-b border-slate-800">
                                <tr>
                                    <th class="py-2 pr-3">#</th>
                                    <th class="py-2 pr-3">Stage</th>
                                    <th class="py-2 pr-3">Target</th>
                                    <th class="py-2 pr-3">Status</th>
                                    <th class="py-2 text-right">Update</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800">
                                @foreach ($stages as $stage)
                                    <tr>
                                        <td class="py-3 pr-3 font-mono text-xs text-slate-400">{{ $stage->stage_order }}</td>
                                        <td class="py-3 pr-3 font-medium text-white">{{ $stage->stage_name }}</td>
                                        <td class="py-3 pr-3 font-mono text-xs text-[#C8A96E]">Day {{ $stage->target_day }}</td>
                                        <td class="py-3 pr-3">
                                            <span class="px-2 py-0.5 rounded-full text-[11px] uppercase {{ $stage->status === 'completed' ? 'bg-emerald-500/15 text-emerald-300' : ($stage->status === 'in_progress' ? 'bg-amber-500/15 text-amber-300' : 'bg-slate-800 text-slate-300') }}">
                                                {{ str_replace('_', ' ', $stage->status) }}
                                            </span>
                                        </td>
                                        <td class="py-3 text-right">
                                            @can('pipeline.update')
                                                <form method="POST" action="{{ route('admin.pipeline.updateStage', $stage) }}" class="inline-flex items-center gap-2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="status" class="rounded-lg bg-slate-950 border border-slate-700 px-2 py-1 text-xs text-white">
                                                        @foreach (['pending', 'in_progress', 'completed'] as $st)
                                                            <option value="{{ $st }}" @selected($stage->status === $st)>{{ str_replace('_', ' ', ucfirst($st)) }}</option>
                                                        @endforeach
                                                    </select>
                                                    <button type="submit" class="px-3 py-1 rounded-lg bg-[#C8A96E] text-slate-950 text-xs font-semibold cursor-pointer">Save</button>
                                                </form>
                                            @else
                                                <span class="text-xs text-slate-500">Read-only</span>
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
