<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Command Center') · LTJ Admin</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>

<body class="antialiased" x-data="{
    sidebarOpen: false,
    darkMode: localStorage.getItem('ltj_admin_theme') !== 'light',
    toggleTheme() {
        this.darkMode = !this.darkMode;
        localStorage.setItem('ltj_admin_theme', this.darkMode ? 'dark' : 'light');
    }
}">
    <div class="min-h-screen flex">
        <!-- Mobile Overlay -->
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-black/60 backdrop-blur-sm lg:hidden"></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed lg:sticky top-0 left-0 z-50 h-screen w-68 admin-sidebar border-r border-white/[0.06] flex-shrink-0 flex flex-col transition-transform duration-200 ease-out">
            <!-- Brand Header -->
            <div class="h-16 px-5 flex items-center justify-between border-b border-white/[0.06]">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                    <div
                        class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#EAD1A1] via-[#D4B475] to-[#9A783C] flex items-center justify-center text-[#090B10] font-bold text-xs tracking-wider shadow-lg shadow-[#D4B475]/20 ring-1 ring-[#EAD1A1]/30">
                        LTJ
                    </div>
                    <div class="leading-tight">
                        <div class="text-sm font-semibold tracking-wide text-slate-50">LTJ <span
                                class="text-[#D4B475]">Command</span></div>
                        <div class="text-[10px] uppercase tracking-[0.2em] text-slate-500">Fashion Democracy</div>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-3 py-5 space-y-6 overflow-y-auto admin-scroll text-[13px]">
                <div>
                    <div class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-500">Overview
                    </div>
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#C8A96E]/15 text-[#DFC592] font-medium ring-1 ring-[#C8A96E]/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                        </svg>
                        Dashboard
                    </a>
                </div>

                @canany(['products.view', 'categories.view', 'bargains.view'])
                    <div class="space-y-1">
                        <div class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-500">Commerce
                        </div>
                        @can('products.view')
                            <a href="{{ route('admin.products.index') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.products.*') ? 'bg-[#C8A96E]/15 text-[#DFC592] font-medium ring-1 ring-[#C8A96E]/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                                </svg>
                                Products
                            </a>
                        @endcan
                        @can('categories.view')
                            <a href="{{ route('admin.categories.index') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.categories.*') ? 'bg-[#C8A96E]/15 text-[#DFC592] font-medium ring-1 ring-[#C8A96E]/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3zM6 6h.008v.008H6V6z" />
                                </svg>
                                Categories
                            </a>
                        @endcan
                        @can('bargains.view')
                            <a href="{{ route('admin.bargains.index') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.bargains.*') ? 'bg-[#C8A96E]/15 text-[#DFC592] font-medium ring-1 ring-[#C8A96E]/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                                </svg>
                                Bargain Queue
                            </a>
                        @endcan
                    </div>
                    <a href="{{ route('admin.products.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.products.*') ? 'bg-[#C8A96E]/15 text-[#DFC592] font-medium ring-1 ring-[#C8A96E]/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                        </svg>
                        Products
                    </a>
                    <a href="{{ route('admin.categories.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.categories.*') ? 'bg-[#C8A96E]/15 text-[#DFC592] font-medium ring-1 ring-[#C8A96E]/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3zM6 6h.008v.008H6V6z" />
                        </svg>
                        Categories
                    </a>
                    <a href="{{ route('admin.brands.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.brands.*') ? 'bg-[#C8A96E]/15 text-[#DFC592] font-medium ring-1 ring-[#C8A96E]/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 3.75V16.5L12 14.25 7.5 16.5V3.75m9 0H18A2.25 2.25 0 0120.25 6v12A2.25 2.25 0 0118 20.25H6A2.25 2.25 0 013.75 18V6A2.25 2.25 0 016 3.75h1.5m9 0h-9" />
                        </svg>
                        Brands
                    </a>
                    <a href="{{ route('admin.sizes.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.sizes.*') ? 'bg-[#C8A96E]/15 text-[#DFC592] font-medium ring-1 ring-[#C8A96E]/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5L7.5 3m0 0L12 7.5M7.5 3v13.5m13.5 0L16.5 21m0 0L12 16.5m4.5 4.5V7.5" />
                        </svg>
                        Sizes
                    </a>
                    <a href="{{ route('admin.bargains.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.bargains.*') ? 'bg-[#C8A96E]/15 text-[#DFC592] font-medium ring-1 ring-[#C8A96E]/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                        </svg>
                        Bargain Queue
                    </a>
                </div>

                @canany(['supply.view', 'intelligence.view', 'pipeline.view', 'royalties.view', 'experience.view'])
                    <div class="space-y-1">
                        <div class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-500">
                            Operations</div>
                        @can('supply.view')
                            <a href="{{ route('admin.supply.index') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.supply.*') ? 'bg-[#C8A96E]/15 text-[#DFC592] font-medium ring-1 ring-[#C8A96E]/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                                </svg>
                                Supply & Materials
                            </a>
                        @endcan
                        @can('intelligence.view')
                            <a href="{{ route('admin.intelligence.index') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.intelligence.*') ? 'bg-[#C8A96E]/15 text-[#DFC592] font-medium ring-1 ring-[#C8A96E]/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                                </svg>
                                LTJ Intelligence
                            </a>
                        @endcan
                        @can('pipeline.view')
                            <a href="{{ route('admin.pipeline.index') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.pipeline.*') ? 'bg-[#C8A96E]/15 text-[#DFC592] font-medium ring-1 ring-[#C8A96E]/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Every 45 Pipeline
                            </a>
                        @endcan
                        @can('royalties.view')
                            <a href="{{ route('admin.royalties.index') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.royalties.*') ? 'bg-[#C8A96E]/15 text-[#DFC592] font-medium ring-1 ring-[#C8A96E]/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Creator Royalties
                            </a>
                        @endcan
                        @can('experience.view')
                            <a href="{{ route('admin.experience-legacy.index') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.experience-legacy.*') ? 'bg-[#C8A96E]/15 text-[#DFC592] font-medium ring-1 ring-[#C8A96E]/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35" />
                                </svg>
                                Experience & Legacy
                            </a>
                        @endcan
                    </div>
                @endcanany

                @canany(['designs.view', 'humanity.view'])
                    <div class="space-y-1">
                        <div class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-500">
                            Community & Impact</div>
                        @can('designs.view')
                            <a href="{{ route('admin.designs.index') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.designs.*') ? 'bg-[#C8A96E]/15 text-[#DFC592] font-medium ring-1 ring-[#C8A96E]/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42" />
                                </svg>
                                Community Designs
                            </a>
                        @endcan
                        @can('humanity.view')
                            <a href="{{ route('admin.humanity.index') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.humanity.*') ? 'bg-emerald-500/15 text-emerald-300 font-medium ring-1 ring-emerald-500/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                </svg>
                                Humanity Tracker
                            </a>
                        @endcan
                    </div>
                @endcanany

                @canany(['roles.view', 'users.view', 'audit.view'])
                    <div class="space-y-1">
                        <div class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-500">
                            Governance & Access</div>
                        @can('roles.view')
                            <a href="{{ route('admin.roles.index') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.roles.*') ? 'bg-[#C8A96E]/15 text-[#DFC592] font-medium ring-1 ring-[#C8A96E]/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                </svg>
                                Roles & Permissions
                            </a>
                        @endcan
                        @can('users.view')
                            <a href="{{ route('admin.users.index') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.users.*') ? 'bg-[#C8A96E]/15 text-[#DFC592] font-medium ring-1 ring-[#C8A96E]/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                                </svg>
                                Staff Access
                            </a>
                        @endcan
                        @can('audit.view')
                            <a href="{{ route('admin.audit-logs.index') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.audit-logs.*') ? 'bg-[#C8A96E]/15 text-[#DFC592] font-medium ring-1 ring-[#C8A96E]/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                </svg>
                                Audit Logs
                            </a>
                        @endcan
                    </div>
                @endcanany
            </nav>

            <!-- Sidebar Footer -->
            <div class="p-4 border-t border-white/[0.06] space-y-3">
                @auth
                    <div class="flex items-center gap-3 px-2">
                        <div
                            class="w-8 h-8 rounded-full bg-[#D4B475]/15 border border-[#D4B475]/35 flex items-center justify-center text-xs font-semibold text-[#EAD1A1]">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="text-xs font-medium text-slate-100 truncate">{{ auth()->user()->name }}</div>
                            <div class="text-[10px] uppercase tracking-wider text-[#D4B475] truncate">
                                {{ str_replace('_', ' ', auth()->user()->role) }}</div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full text-xs py-2 rounded-xl border border-white/[0.06] bg-white/[0.03] hover:bg-rose-500/12 hover:border-rose-500/30 hover:text-rose-300 text-slate-300 transition cursor-pointer">
                            Sign Out
                        </button>
                    </form>
                @endauth
            </div>
        </aside>

        <!-- Main Area (Dark / Light Toggleable, Sidebar Stays Fixed #0D1017) -->
        <div class="flex-1 flex flex-col min-w-0 transition-colors duration-200"
            :class="darkMode ? 'admin-dark bg-[#090B10] text-slate-200' : 'admin-light bg-[#F4F6F9] text-slate-900'">
            <!-- Sticky Topbar -->
            <header
                class="sticky top-0 z-30 h-16 px-6 lg:px-8 border-b backdrop-blur-xl flex items-center justify-between gap-4 transition-colors duration-200"
                :class="darkMode ? 'border-white/[0.06] bg-[#0D1017]/80' : 'border-slate-200 bg-white/90'">
                <div class="flex items-center gap-3 min-w-0">
                    <button @click="sidebarOpen = true"
                        class="lg:hidden p-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/[0.05]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                    <h1 class="text-base lg:text-lg font-semibold tracking-tight truncate"
                        :class="darkMode ? 'text-slate-50' : 'text-slate-900'">@yield('header', 'Command Center')</h1>
                </div>

                <div class="flex items-center gap-3">
                    <button type="button" @click="toggleTheme()"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border text-xs transition cursor-pointer"
                        :class="darkMode ? 'border-white/[0.1] bg-white/[0.03] text-slate-200 hover:border-[#D4B475]/60 hover:text-[#EAD1A1]' :
                            'border-slate-300 text-slate-700 hover:border-[#C8A96E] hover:text-slate-900'"
                        title="Toggle Content Theme">
                        <svg x-show="darkMode" class="w-3.5 h-3.5 text-[#D4B475]" fill="none"
                            stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                        </svg>
                        <svg x-show="!darkMode" x-cloak class="w-3.5 h-3.5 text-slate-700" fill="none"
                            stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                        </svg>
                        <span x-text="darkMode ? 'Light' : 'Dark'"></span>
                    </button>

                    <span
                        class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/10 border border-emerald-400/20 text-[11px] font-medium text-emerald-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse shadow-[0_0_8px_rgba(52,211,153,0.8)]"></span>
                        System Live
                    </span>
                    <a href="/" target="_blank" class="px-3.5 py-1.5 rounded-full border text-xs transition"
                        :class="darkMode ? 'border-white/[0.1] bg-white/[0.03] text-slate-300 hover:border-[#D4B475]/60 hover:text-[#EAD1A1]' :
                            'border-slate-300 text-slate-700 hover:border-[#C8A96E] hover:text-slate-900'">
                        Storefront ↗
                    </a>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 p-6 lg:p-8 admin-scroll">
                @if (session('success'))
                    <div
                        class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                        <svg class="w-4 h-4 flex-shrink-0 text-emerald-400" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div
                        class="mb-6 rounded-2xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div
                        class="mb-6 rounded-2xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>
