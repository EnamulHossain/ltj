<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login · LTJ Command Center</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="admin-auth-bg text-slate-100 min-h-screen flex items-center justify-center p-6 antialiased">
    <div class="w-full max-w-md rounded-2xl border border-slate-800 bg-slate-900/95 backdrop-blur-xl p-8 shadow-[0_24px_60px_-20px_rgba(0,0,0,0.85)] ring-1 ring-inset ring-white/[0.04]">
        <div class="text-center mb-8">
            <div class="mx-auto w-12 h-12 rounded-xl bg-gradient-to-br from-[#EAD1A1] via-[#D4B475] to-[#9A783C] flex items-center justify-center text-[#090B10] font-bold text-sm tracking-wider shadow-lg shadow-[#D4B475]/25 ring-1 ring-[#EAD1A1]/30 mb-4">
                LTJ
            </div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-50">Admin Command Center</h1>
            <p class="text-xs text-slate-400 mt-1.5">Laravel Blade · Strictly separated from Inertia storefront</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-xs text-rose-200">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.attempt') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-[11px] font-medium uppercase tracking-[0.14em] text-slate-400 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email', 'admin@ltjfashion.com') }}" required
                       class="w-full rounded-xl bg-slate-950 border border-slate-700 px-4 py-2.5 text-sm text-white focus:border-[#D4B475] focus:ring-2 focus:ring-[#D4B475]/15 focus:outline-none transition">
            </div>
            <div>
                <label class="block text-[11px] font-medium uppercase tracking-[0.14em] text-slate-400 mb-1.5">Password</label>
                <input type="password" name="password" value="password" required
                       class="w-full rounded-xl bg-slate-950 border border-slate-700 px-4 py-2.5 text-sm text-white focus:border-[#D4B475] focus:ring-2 focus:ring-[#D4B475]/15 focus:outline-none transition">
            </div>
            <button type="submit"
                    class="w-full py-3 rounded-xl bg-gradient-to-r from-[#E2C68A] to-[#C9A663] text-[#090B10] text-xs font-semibold uppercase tracking-[0.18em] shadow-lg shadow-[#D4B475]/25 hover:brightness-105 transition cursor-pointer">
                Sign In to Admin
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-800 text-center text-xs text-slate-400">
            Super Admin: <span class="text-[#D4B475] font-medium">admin@ltjfashion.com</span> / <span class="text-slate-200">password</span>
        </div>
    </div>
</body>
</html>
