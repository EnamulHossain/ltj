<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 Access Denied · LTJ</title>
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="bg-[#070A0F] text-slate-100 min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-md rounded-2xl border border-slate-800 bg-slate-900 p-8 text-center shadow-2xl space-y-5">
        <div class="mx-auto w-12 h-12 rounded-xl bg-rose-500/15 border border-rose-500/30 flex items-center justify-center text-rose-300 font-bold text-lg">
            403
        </div>
        <div>
            <h1 class="text-xl font-semibold text-white">Access Denied</h1>
            <p class="mt-2 text-sm text-slate-400">
                {{ $exception->getMessage() ?: 'You do not have permission to perform this action or view this section.' }}
            </p>
        </div>
        <div class="flex items-center justify-center gap-3 pt-2">
            <a href="{{ route('admin.dashboard') }}"
               class="px-4 py-2 rounded-xl bg-[#C8A96E] text-slate-950 text-xs font-semibold uppercase tracking-wider hover:bg-[#d8bb84] transition">
                Admin Dashboard
            </a>
            <a href="{{ route('home') }}"
               class="px-4 py-2 rounded-xl border border-slate-700 text-xs text-slate-300 hover:text-white transition">
                Storefront
            </a>
        </div>
    </div>
</body>
</html>
