<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login &middot; LTJ Command Center</title>
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="flex min-h-screen items-center justify-center bg-gray-50 p-6 antialiased dark:bg-gray-900">
    <div class="absolute end-6 top-6">
        <button type="button" x-data class="flex size-11 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-500 shadow-theme-xs transition hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-800 dark:text-gray-400"
            @click="$store.theme.toggle()" aria-label="Toggle theme">
            <x-svg.sun x-show="$store.theme.isDark" x-cloak />
            <x-svg.moon x-show="!$store.theme.isDark" />
        </button>
    </div>

    <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-8 shadow-theme-lg dark:border-gray-800 dark:bg-white/3 sm:p-10"
        x-data="{ show: false }">
        <div class="mb-8 text-center">
            <div class="mx-auto mb-4 flex size-14 items-center justify-center rounded-2xl bg-brand-500 text-base font-bold tracking-wider text-white shadow-theme-md">LTJ</div>
            <h1 class="text-title-sm font-semibold text-gray-800 dark:text-white/90">Admin Command Center</h1>
            <p class="mt-1.5 text-sm text-gray-500 dark:text-gray-400">Sign in to manage the LTJ platform</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 flex items-start gap-3 rounded-xl border border-error-200 bg-error-50 px-4 py-3 text-sm text-error-600 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-500" role="alert">
                <x-svg.alert class="mt-0.5 size-5 shrink-0" />
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.attempt') }}" class="space-y-5">
            @csrf
            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Email</label>
                <x-ui.input id="email" type="email" name="email" value="{{ old('email', 'admin@ltjfashion.com') }}" required autocomplete="username" />
            </div>
            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Password</label>
                <div class="relative">
                    <x-ui.input id="password" x-bind:type="show ? 'text' : 'password'" type="password" name="password" value="password" required autocomplete="current-password" class="pe-11" />
                    <button type="button" @click="show = !show" class="absolute end-4 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-400" :aria-label="show ? 'Hide password' : 'Show password'">
                        <x-svg.eye x-show="!show" class="size-5" />
                        <x-svg.eye-close x-show="show" x-cloak class="size-5" />
                    </button>
                </div>
            </div>
            <x-ui.button type="submit" size="lg" class="w-full">Sign In to Admin</x-ui.button>
        </form>

        <div class="mt-6 border-t border-gray-200 pt-5 text-center text-xs text-gray-500 dark:border-gray-800 dark:text-gray-400">
            Super Admin: <span class="font-medium text-brand-500">admin@ltjfashion.com</span> / <span class="text-gray-800 dark:text-white/90">password</span>
        </div>
    </div>
</body>
</html>
