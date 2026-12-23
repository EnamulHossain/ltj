@extends('admin.layouts.app')

@section('title', 'Audit Logs')
@section('header', 'RBAC & System Audit Trail')

@section('content')
    <div class="space-y-6">
        <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="rounded-2xl border border-slate-800 bg-slate-900 p-4 grid sm:grid-cols-5 gap-3 items-end">
            <div>
                <label class="block text-xs text-slate-400 mb-1">Actor</label>
                <select name="user_id" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-xs text-white">
                    <option value="">All Actors</option>
                    @foreach ($actors as $actor)
                        <option value="{{ $actor->id }}" @selected((string) $actorId === (string) $actor->id)>{{ $actor->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">Action</label>
                <select name="action" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-xs text-white">
                    <option value="">All Actions</option>
                    @foreach ($actions as $act)
                        <option value="{{ $act }}" @selected($action === $act)>{{ $act }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">From Date</label>
                <input type="date" name="from" value="{{ $from }}" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-xs text-white">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">To Date</label>
                <input type="date" name="to" value="{{ $to }}" class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-xs text-white">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 rounded-lg bg-[#C8A96E] text-slate-950 text-xs font-semibold cursor-pointer">Filter</button>
                <a href="{{ route('admin.audit-logs.index') }}" class="px-3 py-2 rounded-lg border border-slate-700 text-xs text-slate-300">Reset</a>
            </div>
        </form>

        <div class="rounded-2xl border border-slate-800 bg-slate-900 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-950/60 text-xs uppercase text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="px-5 py-3.5">Timestamp</th>
                            <th class="px-5 py-3.5">Actor</th>
                            <th class="px-5 py-3.5">Action</th>
                            <th class="px-5 py-3.5">Target</th>
                            <th class="px-5 py-3.5">Details (Old → New)</th>
                            <th class="px-5 py-3.5">IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse ($logs as $log)
                            <tr class="hover:bg-slate-800/40 align-top">
                                <td class="px-5 py-3.5 text-xs text-slate-400 whitespace-nowrap">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                                <td class="px-5 py-3.5">
                                    <div class="text-xs font-medium text-white">{{ $log->user?->name ?? 'System' }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $log->user?->email }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2 py-0.5 rounded font-mono text-[11px] bg-[#C8A96E]/15 text-[#C8A96E]">{{ $log->action }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-300">
                                    {{ $log->auditable_type ? class_basename($log->auditable_type).' #'.$log->auditable_id : '—' }}
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-300 max-w-md">
                                    <pre class="whitespace-pre-wrap font-mono text-[11px] text-slate-400">{{ json_encode($log->meta, JSON_UNESCAPED_SLASHES) }}</pre>
                                </td>
                                <td class="px-5 py-3.5 font-mono text-xs text-slate-500">{{ $log->ip_address ?: '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">No audit entries match your filters.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $logs->links() }}
    </div>
@endsection
