@php
    $menuGroups = [
        [
            'title' => 'Overview',
            'items' => [
                ['name' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
            ],
        ],
        [
            'title' => 'Commerce',
            'items' => [
                ['name' => 'Products', 'icon' => 'box', 'route' => 'admin.products.index', 'active' => 'admin.products.*', 'children' => [
                    ['name' => 'All Products', 'route' => 'admin.products.index', 'active' => 'admin.products.*', 'can' => 'products.view'],
                    ['name' => 'Categories', 'route' => 'admin.categories.index', 'active' => 'admin.categories.*', 'can' => 'categories.view'],
                    ['name' => 'Brands', 'route' => 'admin.brands.index', 'active' => 'admin.brands.*', 'can' => 'brands.view'],
                    ['name' => 'Sizes', 'route' => 'admin.sizes.index', 'active' => 'admin.sizes.*', 'can' => 'sizes.view'],
                ]],
                ['name' => 'Bargain Queue', 'icon' => 'chat', 'route' => 'admin.bargains.index', 'active' => 'admin.bargains.*', 'can' => 'bargains.view'],
            ],
        ],
        [
            'title' => 'Operations',
            'items' => [
                ['name' => 'Supply & Materials', 'icon' => 'database', 'route' => 'admin.supply.index', 'active' => 'admin.supply.*', 'can' => 'supply.view'],
                ['name' => 'LTJ Intelligence', 'icon' => 'bar-chart', 'route' => 'admin.intelligence.index', 'active' => 'admin.intelligence.*', 'can' => 'intelligence.view'],
                ['name' => 'Every 45 Pipeline', 'icon' => 'time', 'route' => 'admin.pipeline.index', 'active' => 'admin.pipeline.*', 'can' => 'pipeline.view'],
                ['name' => 'Creator Royalties', 'icon' => 'target', 'route' => 'admin.royalties.index', 'active' => 'admin.royalties.*', 'can' => 'royalties.view'],
                ['name' => 'Experience & Legacy', 'icon' => 'globe', 'route' => 'admin.experience-legacy.index', 'active' => 'admin.experience-legacy.*', 'can' => 'experience.view'],
            ],
        ],
        [
            'title' => 'Community & Impact',
            'items' => [
                ['name' => 'Community Designs', 'icon' => 'pencil', 'route' => 'admin.designs.index', 'active' => 'admin.designs.*', 'can' => 'designs.view'],
                ['name' => 'Humanity Tracker', 'icon' => 'check-circle', 'route' => 'admin.humanity.index', 'active' => 'admin.humanity.*', 'can' => 'humanity.view'],
            ],
        ],
        [
            'title' => 'Governance & Access',
            'items' => [
                ['name' => 'Roles & Permissions', 'icon' => 'key', 'route' => 'admin.roles.index', 'active' => 'admin.roles.*', 'can' => 'roles.view'],
                ['name' => 'Staff Access', 'icon' => 'users', 'route' => 'admin.users.index', 'active' => 'admin.users.*', 'can' => 'users.view'],
                ['name' => 'Audit Logs', 'icon' => 'file', 'route' => 'admin.audit-logs.index', 'active' => 'admin.audit-logs.*', 'can' => 'audit.view'],
            ],
        ],
    ];
@endphp

<aside id="sidebar"
    class="fixed top-0 start-0 z-50 flex h-screen w-[90px] flex-col border-gray-200 bg-white px-5 text-gray-900 transition-all duration-300 ease-in-out ltr:border-r max-xl:z-101 max-xl:w-[290px] max-xl:duration-200 dark:border-gray-800 dark:bg-gray-900 [.sidebar-expanded_&]:min-w-[290px]"
    :class="$store.sidebar.isMobileOpen ? 'translate-x-0' : 'max-xl:-translate-x-full'"
    @mouseenter="$store.sidebar.setHovered(true)"
    @mouseleave="$store.sidebar.setHovered(false)">

    <div class="flex items-center justify-center gap-3 py-8 [.sidebar-expanded_&]:justify-start">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
            <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-brand-500 text-sm font-bold tracking-wide text-white">LTJ</span>
            <span class="hidden [.sidebar-expanded_&]:inline text-lg font-semibold tracking-wide text-gray-800 dark:text-white/90">Command Center</span>
        </a>
    </div>

    <div class="no-scrollbar flex flex-col overflow-y-auto duration-300 ease-linear">
        <nav class="mb-6">
            <div class="flex flex-col gap-4">
                @foreach ($menuGroups as $group)
                    @php
                        $allowed = fn (array $entry): bool => ! isset($entry['can']) || auth()->user()?->can($entry['can']);
                        $visibleItems = collect($group['items'])
                            ->map(function (array $item) use ($allowed): array {
                                if (isset($item['children'])) {
                                    $item['children'] = array_values(array_filter($item['children'], $allowed));
                                }

                                return $item;
                            })
                            ->filter(fn (array $item): bool => isset($item['children']) ? $item['children'] !== [] : $allowed($item));
                    @endphp
                    @continue($visibleItems->isEmpty())
                    <div>
                        <h2 class="mb-3 flex justify-center text-xs leading-5 text-gray-400 uppercase [.sidebar-expanded_&]:justify-start">
                            <span class="hidden [.sidebar-expanded_&]:inline">{{ $group['title'] }}</span>
                            <span class="block [.sidebar-expanded_&]:hidden h-px w-6 bg-gray-200 dark:bg-gray-800" aria-hidden="true"></span>
                        </h2>
                        <ul class="flex flex-col gap-1">
                            @foreach ($visibleItems as $item)
                                @php
                                    $isActive = request()->routeIs($item['active']);
                                    $children = $item['children'] ?? null;
                                    $childActive = $children && collect($children)->contains(fn (array $child): bool => request()->routeIs($child['active']));
                                @endphp
                                <li>
                                    @if ($children)
                                        <div x-data="{ open: {{ $childActive ? 'true' : 'false' }} }">
                                            <button type="button" title="{{ $item['name'] }}"
                                                class="menu-item group xl:justify-center [.sidebar-expanded_&]:xl:justify-start {{ $childActive ? 'menu-item-active' : 'menu-item-inactive' }}"
                                               
                                                @click="$store.sidebar.isOpen ? open = !open : window.location.assign('{{ route($children[0]['route']) }}')"
                                                :aria-expanded="open">
                                                <span class="{{ $childActive ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}">
                                                    <x-dynamic-component :component="'svg.'.$item['icon']" class="size-6" />
                                                </span>
                                                <span class="hidden [.sidebar-expanded_&]:inline menu-item-text">{{ $item['name'] }}</span>
                                                <x-svg.chevron-down class="hidden [.sidebar-expanded_&]:block ms-auto size-5 transition-transform duration-200"
                                                    x-bind:class="open ? 'rotate-180' : ''" />
                                            </button>

                                            <div x-show="open" class="hidden [.sidebar-expanded_&]:block" @if (! $childActive) style="display: none;" @endif
                                                x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                                                x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
                                                <ul class="mt-2 space-y-1 ps-9">
                                                    @foreach ($children as $child)
                                                        <li>
                                                            <a href="{{ route($child['route']) }}"
                                                                class="menu-dropdown-item {{ request()->routeIs($child['active']) ? 'menu-dropdown-item-active' : 'menu-dropdown-item-inactive' }}">
                                                                {{ $child['name'] }}
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    @else
                                        <a href="{{ route($item['route']) }}" title="{{ $item['name'] }}"
                                            class="menu-item group xl:justify-center [.sidebar-expanded_&]:xl:justify-start {{ $isActive ? 'menu-item-active' : 'menu-item-inactive' }}"
                                           >
                                            <span class="{{ $isActive ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}">
                                                <x-dynamic-component :component="'svg.'.$item['icon']" class="size-6" />
                                            </span>
                                            <span class="hidden [.sidebar-expanded_&]:inline menu-item-text">{{ $item['name'] }}</span>
                                        </a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </nav>

        <div class="mt-auto mb-4 hidden [.sidebar-expanded_&]:block">
            <div class="rounded-2xl bg-gray-50 px-4 py-5 text-center dark:bg-white/3">
                <h3 class="mb-2 font-semibold text-gray-900 dark:text-white">Storefront</h3>
                <p class="mb-4 text-sm text-gray-500 dark:text-gray-400">See how customers experience LTJ.</p>
                <a href="/" target="_blank" rel="noopener"
                    class="flex items-center justify-center rounded-lg bg-brand-500 p-3 text-sm font-medium text-white transition hover:bg-brand-600">
                    Open Storefront
                </a>
            </div>
        </div>
    </div>
</aside>
