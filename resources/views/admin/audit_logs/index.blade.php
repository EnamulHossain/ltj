@extends('admin.layouts.app')

@section('title', 'Audit Logs')
@section('header', 'RBAC & System Audit Trail')

@section('content')
    <div class="space-y-6">
        <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 p-4 grid sm:grid-cols-5 gap-3 items-end">
            <div>
                <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Actor</label>
                <select name="user_id" class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-xs text-gray-800 dark:text-white/90">
                    <option value="">All Actors</option>
                    @foreach ($actors as $actor)
                        <option value="{{ $actor->id }}" @selected((string) $actorId === (string) $actor->id)>{{ $actor->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Action</label>
                <select name="action" class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-xs text-gray-800 dark:text-white/90">
                    <option value="">All Actions</option>
                    @foreach ($actions as $act)
                        <option value="{{ $act }}" @selected($action === $act)>{{ $act }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">From Date</label>
                <input type="text" data-datepicker name="from" value="{{ $from }}" class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-xs text-gray-800 dark:text-white/90">
            </div>
            <div>
                <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">To Date</label>
                <input type="text" data-datepicker name="to" value="{{ $to }}" class="w-full rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 px-3 py-2 text-xs text-gray-800 dark:text-white/90">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 rounded-lg bg-brand-500 text-white text-xs font-semibold cursor-pointer">Filter</button>
                <a href="{{ route('admin.audit-logs.index') }}" class="px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-700 text-xs text-gray-700 dark:text-gray-300">Reset</a>
            </div>
        </form>

        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/3 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 dark:bg-white/3 text-xs uppercase text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-800">
                        <tr>
                            <th class="px-5 py-3.5">Timestamp</th>
                            <th class="px-5 py-3.5">Actor</th>
                            <th class="px-5 py-3.5">Action</th>
                            <th class="px-5 py-3.5">Target</th>
                            <th class="px-5 py-3.5">Details (Old → New)</th>
                            <th class="px-5 py-3.5">IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @forelse ($logs as $log)
                            <tr class="hover:bg-gray-50 hover:dark:bg-white/3 align-top">
                                <td class="px-5 py-3.5 text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                                <td class="px-5 py-3.5">
                                    <div class="text-xs font-medium text-gray-800 dark:text-white/90">{{ $log->user?->name ?? 'System' }}</div>
                                    <div class="text-[11px] text-gray-500 dark:text-gray-400">{{ $log->user?->email }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2 py-0.5 rounded font-mono text-[11px] bg-brand-50 dark:bg-brand-500/15 text-brand-500 dark:text-brand-400">{{ $log->action }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-gray-700 dark:text-gray-300">
                                    {{ $log->auditable_type ? class_basename($log->auditable_type).' #'.$log->auditable_id : '—' }}
                                </td>
                                <td class="px-5 py-3.5 text-xs text-gray-700 dark:text-gray-300 max-w-md">
                                    <pre class="whitespace-pre-wrap font-mono text-[11px] text-gray-500 dark:text-gray-400">{{ json_encode($log->meta, JSON_UNESCAPED_SLASHES) }}</pre>
                                </td>
                                <td class="px-5 py-3.5 font-mono text-xs text-gray-500 dark:text-gray-400">{{ $log->ip_address ?: '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-8 text-center text-gray-500 dark:text-gray-400">No audit entries match your filters.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $logs->links() }}
    </div>
@endsection
