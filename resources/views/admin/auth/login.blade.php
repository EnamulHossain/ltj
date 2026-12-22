<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login · LTJ Command Center</title>
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-md rounded-2xl border border-slate-800 bg-slate-900 p-8 shadow-2xl">
        <div class="text-center mb-8">
            <div class="mx-auto w-12 h-12 rounded-xl bg-[#C8A96E]/20 border border-[#C8A96E]/50 flex items-center justify-center text-[#C8A96E] font-bold mb-4">
                LTJ
            </div>
            <h1 class="text-2xl font-semibold text-white">Admin Command Center</h1>
            <p class="text-xs text-slate-400 mt-1">Laravel Blade · Strictly separated from Inertia storefront</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-xs text-rose-200">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.attempt') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs uppercase tracking-wider text-slate-400 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email', 'admin@ltjfashion.com') }}" required
                       class="w-full rounded-xl bg-slate-950 border border-slate-700 px-4 py-2.5 text-sm text-white focus:border-[#C8A96E] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-slate-400 mb-1.5">Password</label>
                <input type="password" name="password" value="password" required
                       class="w-full rounded-xl bg-slate-950 border border-slate-700 px-4 py-2.5 text-sm text-white focus:border-[#C8A96E] focus:outline-none">
            </div>
            <button type="submit"
                    class="w-full py-3 rounded-xl bg-[#C8A96E] text-slate-950 text-xs font-semibold uppercase tracking-widest hover:bg-[#d8bb84] transition cursor-pointer">
                Sign In to Admin
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-800 text-center text-xs text-slate-400">
            Super Admin: <span class="text-[#C8A96E]">admin@ltjfashion.com</span> / <span class="text-slate-200">password</span>
        </div>
    </div>
</body>
</html>
