<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50 dark:bg-gray-900">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Command Center') &mdash; LTJ Admin</title>

    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
        if (window.innerWidth >= 1280 && localStorage.getItem('sidebarExpanded') !== 'false') {
            document.documentElement.classList.add('sidebar-expanded', 'sidebar-pinned');
        }
    </script>
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>

<body>
    <div class="min-h-screen xl:flex" x-data
        x-effect="document.documentElement.classList.toggle('sidebar-expanded', $store.sidebar.isOpen); document.documentElement.classList.toggle('sidebar-pinned', $store.sidebar.isExpanded)">
        <div x-show="$store.sidebar.isMobileOpen" x-cloak @click="$store.sidebar.setMobileOpen(false)"
            x-transition:enter="transition-opacity duration-200" x-transition:enter-start="opacity-0"
            x-transition:leave="transition-opacity duration-200" x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-100 bg-black/50 xl:hidden dark:bg-black/70"></div>

        @include('admin.layouts.partials.sidebar')

        <div class="ml-0 min-w-0 flex-1 transition-all duration-300 ease-in-out xl:ml-[90px] [.sidebar-pinned_&]:xl:ml-[290px]">
            @include('admin.layouts.partials.header')

            <main class="mx-auto max-w-(--breakpoint-2xl) p-4 md:p-6">
                <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-white/90">@yield('header', 'Command Center')</h2>
                    <nav>
                        <ol class="flex items-center gap-1.5 text-sm">
                            <li>
                                <a class="inline-flex items-center gap-1.5 text-gray-500 dark:text-gray-400" href="{{ route('admin.dashboard') }}">
                                    Admin
                                    <x-svg.chevron-right class="size-4" />
                                </a>
                            </li>
                            <li class="text-gray-800 dark:text-white/90">@yield('title', 'Dashboard')</li>
                        </ol>
                    </nav>
                </div>

                @yield('content')
            </main>

            <footer class="px-6 pb-6 text-sm text-gray-500 dark:text-gray-400">
                &copy; {{ date('Y') }} LTJ Command Center &mdash; Fashion Democracy
            </footer>
        </div>
    </div>


    {{-- Toasts: flash messages and validation errors --}}
    @php
        $toasts = collect();
        if (session('success')) { $toasts->push(['type' => 'success', 'message' => session('success')]); }
        if (session('error')) { $toasts->push(['type' => 'error', 'message' => session('error')]); }
        if ($errors->any()) { $toasts->push(['type' => 'error', 'message' => $errors->count() === 1 ? $errors->first() : $errors->first().' (+'.($errors->count() - 1).' more)']); }
    @endphp
    <div x-data x-init="@js($toasts->values()).forEach((t) => $store.toast.push(t.type, t.message))"
        class="pointer-events-none fixed end-4 top-20 z-999999 flex w-[calc(100vw-2rem)] max-w-sm flex-col gap-3 sm:end-6" aria-live="polite">
        <template x-for="toast in $store.toast.items" :key="toast.id">
            <div x-data="{ show: false, paused: false, left: toast.duration, timer: null,
                    start() { this.timer = setInterval(() => { if (!this.paused) { this.left -= 100; if (this.left <= 0) this.close(); } }, 100); },
                    close() { clearInterval(this.timer); this.show = false; setTimeout(() => $store.toast.dismiss(toast.id), 200); } }"
                x-init="$nextTick(() => show = true); start()" @mouseenter="paused = true" @mouseleave="paused = false"
                x-show="show" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-x-6" x-transition:enter-end="opacity-100 translate-x-0"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0 translate-x-6"
                :role="toast.type === 'error' ? 'alert' : 'status'"
                class="pointer-events-auto relative overflow-hidden rounded-xl border bg-white p-4 shadow-theme-lg dark:bg-gray-dark"
                :class="toast.type === 'success' ? 'border-success-200 dark:border-success-500/30' : toast.type === 'error' ? 'border-error-200 dark:border-error-500/30' : 'border-gray-200 dark:border-gray-800'">
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 shrink-0" :class="toast.type === 'success' ? 'text-success-500' : toast.type === 'error' ? 'text-error-500' : 'text-brand-500'">
                        <x-svg.check-circle x-show="toast.type !== 'error'" class="size-5" />
                        <x-svg.alert x-show="toast.type === 'error'" class="size-5" />
                    </span>
                    <p class="flex-1 text-sm text-gray-800 dark:text-white/90" x-text="toast.message"></p>
                    <button type="button" @click="close()" aria-label="Dismiss" class="text-gray-400 transition hover:text-gray-600 dark:hover:text-gray-300"><x-svg.x class="size-5" /></button>
                </div>
                <div class="absolute inset-x-0 bottom-0 h-0.5 bg-gray-100 dark:bg-white/5">
                    <div class="h-full transition-[width] duration-100 ease-linear" :style="`width: ${Math.max(0, left / toast.duration * 100)}%`"
                        :class="toast.type === 'success' ? 'bg-success-500' : toast.type === 'error' ? 'bg-error-500' : 'bg-brand-500'"></div>
                </div>
            </div>
        </template>
    </div>

    @stack('scripts')
</body>

</html>
