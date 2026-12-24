<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 Access Denied &middot; LTJ</title>
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-gray-50 p-6 dark:bg-gray-900">
    <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-8 text-center shadow-theme-lg dark:border-gray-800 dark:bg-white/3">
        <div class="mx-auto mb-5 flex size-14 items-center justify-center rounded-2xl bg-error-50 text-lg font-bold text-error-600 dark:bg-error-500/15 dark:text-error-500">403</div>
        <h1 class="text-title-sm font-semibold text-gray-800 dark:text-white/90">Access Denied</h1>
        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
            {{ $exception->getMessage() ?: 'You do not have permission to perform this action or view this section.' }}
        </p>
        <div class="mt-6 flex items-center justify-center gap-3">
            <a href="{{ route('admin.dashboard') }}" class="rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600">Admin Dashboard</a>
            <a href="{{ route('home') }}" class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">Storefront</a>
        </div>
    </div>
</body>
</html>
