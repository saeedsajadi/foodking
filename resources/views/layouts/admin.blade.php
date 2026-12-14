<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@if(($adminUnreadCount ?? 0) > 0)({{ $adminUnreadCount }}) @endif{{ trim($__env->yieldContent('title', 'Dashboard')) }} — {{ $settings->site_name ?? 'Food King' }} Admin</title>
    <link rel="icon" type="image/png" href="{{ $settings?->faviconUrl() ?? asset('images/fk-emblem-transparent.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body font-body text-charcoal antialiased" x-data="adminShell" x-effect="document.documentElement.style.overflow = sidebarOpen ? 'hidden' : ''" @resize.window="if (window.innerWidth >= 1024) sidebarOpen = false" @keydown.escape.window="sidebarOpen = false">
    <div class="min-h-screen lg:flex">
        <div x-show="sidebarOpen" x-cloak x-transition.opacity.duration.200ms @click="sidebarOpen = false" class="fixed inset-0 z-30 bg-ink/70 backdrop-blur-sm lg:hidden" aria-hidden="true"></div>

        <aside class="fixed inset-y-0 left-0 z-40 flex w-72 max-w-[85vw] -translate-x-full flex-col bg-ink text-cream transition-transform duration-300 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0" :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
            <div class="flex shrink-0 items-start justify-between gap-3 border-b border-white/10 px-6 py-5">
                <div>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <img src="{{ asset('images/fk-emblem-transparent.png') }}" alt="" class="h-9 w-9 object-contain">
                        <span class="font-display text-sm font-semibold tracking-[0.2em]">FOOD KING</span>
                    </a>
                    <p class="mt-2 text-[0.65rem] uppercase tracking-[0.22em] text-cream/40">Admin panel</p>
                </div>
                <button type="button" @click="sidebarOpen = false" class="rounded-md p-1.5 text-cream/60 transition-colors hover:bg-white/5 hover:text-cream lg:hidden" aria-label="Close menu">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5" aria-hidden="true">
                        <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>

            <nav class="min-h-0 flex-1 space-y-5 overflow-y-auto overscroll-contain px-3 py-4 text-sm" aria-label="Admin" data-lenis-prevent>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between rounded-md px-3 py-2 {{ request()->routeIs('admin.dashboard') ? 'bg-white/10 text-gold-soft' : 'text-cream/75 hover:bg-white/5 hover:text-cream' }}">
                    <span>Dashboard</span>
                </a>

                @can('manage-content')
                    <div>
                        <p class="px-3 pb-2 text-[0.6rem] uppercase tracking-[0.22em] text-cream/35">Content</p>
                        <div class="space-y-1">
                            @foreach([
                                ['admin.hero.edit', 'Hero'],
                                ['admin.marquee.edit', 'Marquee'],
                                ['admin.story.edit', 'Story'],
                                ['admin.journey.edit', 'Journey'],
                                ['admin.catalog.edit', 'Catalog copy'],
                                ['admin.products.index', 'Products'],
                                ['admin.categories.index', 'Categories'],
                                ['admin.wholesale.edit', 'Wholesale / Contact'],
                                ['admin.footer.edit', 'Footer'],
                            ] as [$route, $label])
                                <a href="{{ route($route) }}" class="block rounded-md px-3 py-2 {{ request()->routeIs($route) || request()->routeIs(str_replace('.edit', '.*', $route)) || request()->routeIs(str_replace('.index', '.*', $route)) ? 'bg-white/10 text-gold-soft' : 'text-cream/70 hover:bg-white/5 hover:text-cream' }}">{{ $label }}</a>
                            @endforeach
                        </div>
                    </div>
                @endcan

                @canany(['manage-navigation', 'manage-messages', 'manage-media', 'manage-settings', 'manage-users', 'view-audit'])
                    <div>
                        <p class="px-3 pb-2 text-[0.6rem] uppercase tracking-[0.22em] text-cream/35">Manage</p>
                        <div class="space-y-1">
                            @can('manage-navigation')
                                <a href="{{ route('admin.navigation.index') }}" class="flex items-center justify-between rounded-md px-3 py-2 {{ request()->routeIs('admin.navigation.*') ? 'bg-white/10 text-gold-soft' : 'text-cream/75 hover:bg-white/5 hover:text-cream' }}"><span>Navigation</span></a>
                            @endcan

                            @can('manage-messages')
                                <a href="{{ route('admin.messages.index') }}" class="flex items-center justify-between rounded-md px-3 py-2 {{ request()->routeIs('admin.messages.*') ? 'bg-white/10 text-gold-soft' : 'text-cream/75 hover:bg-white/5 hover:text-cream' }}">
                                    <span>Messages</span>
                                    @if(($adminUnreadCount ?? 0) > 0)
                                        <span class="rounded-full bg-gold px-2 py-0.5 text-[0.65rem] font-semibold text-ink">{{ $adminUnreadCount }}</span>
                                    @endif
                                </a>
                            @endcan

                            @can('manage-media')
                                <a href="{{ route('admin.media.index') }}" class="flex items-center justify-between rounded-md px-3 py-2 {{ request()->routeIs('admin.media.*') ? 'bg-white/10 text-gold-soft' : 'text-cream/75 hover:bg-white/5 hover:text-cream' }}"><span>Media</span></a>
                            @endcan

                            @can('manage-settings')
                                <a href="{{ route('admin.settings.edit') }}" class="flex items-center justify-between rounded-md px-3 py-2 {{ request()->routeIs('admin.settings.*') ? 'bg-white/10 text-gold-soft' : 'text-cream/75 hover:bg-white/5 hover:text-cream' }}"><span>Settings</span></a>
                                <a href="{{ route('admin.theme.edit') }}" class="flex items-center justify-between rounded-md px-3 py-2 {{ request()->routeIs('admin.theme.*') ? 'bg-white/10 text-gold-soft' : 'text-cream/75 hover:bg-white/5 hover:text-cream' }}"><span>Appearance</span></a>
                            @endcan

                            @can('manage-users')
                                <a href="{{ route('admin.users.index') }}" class="flex items-center justify-between rounded-md px-3 py-2 {{ request()->routeIs('admin.users.*') ? 'bg-white/10 text-gold-soft' : 'text-cream/75 hover:bg-white/5 hover:text-cream' }}"><span>Users</span></a>
                            @endcan

                            @can('view-audit')
                                <a href="{{ route('admin.audit.index') }}" class="flex items-center justify-between rounded-md px-3 py-2 {{ request()->routeIs('admin.audit.*') ? 'bg-white/10 text-gold-soft' : 'text-cream/75 hover:bg-white/5 hover:text-cream' }}"><span>Audit log</span></a>
                            @endcan
                        </div>
                    </div>
                @endcanany
            </nav>

            <div class="shrink-0 border-t border-white/10 px-3 py-3">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="flex items-center justify-between rounded-md px-3 py-2 text-cream/60 transition-colors hover:bg-white/5 hover:text-cream"><span>View site</span><span aria-hidden="true">&nearr;</span></a>
            </div>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="sticky top-0 z-30 flex items-center justify-between gap-4 border-b border-line bg-paper/90 px-4 py-3 backdrop-blur sm:px-6">
                <div class="flex items-center gap-3">
                    <button type="button" class="rounded-md border border-line px-3 py-2 text-xs lg:hidden" @click="sidebarOpen = !sidebarOpen">Menu</button>
                    <div>
                        <p class="text-[0.6rem] uppercase tracking-[0.22em] text-charcoal-soft/60">Food King admin</p>
                        <h1 class="font-display text-xl font-semibold text-charcoal">@yield('title', 'Dashboard')</h1>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    @can('manage-messages')
                        <div class="relative" x-data="{ open: false }">
                            <button type="button" @click="open = !open" class="relative rounded-full border border-line bg-paper px-3 py-2 text-sm" aria-label="Notifications">
                                <span aria-hidden="true">&#9679;</span>
                                @if(($adminUnreadCount ?? 0) > 0)
                                    <span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-burgundy px-1 text-[0.6rem] font-semibold text-cream">{{ $adminUnreadCount }}</span>
                                @endif
                            </button>
                            <div x-show="open" x-cloak @click.outside="open = false" class="absolute right-0 mt-2 w-80 overflow-hidden rounded-md border border-line bg-paper shadow-xl">
                                <div class="flex items-center justify-between border-b border-line px-4 py-3 text-xs uppercase tracking-[0.16em] text-charcoal-soft">
                                    <span>Unread messages</span>
                                    <a href="{{ route('admin.messages.index', ['read' => 'unread']) }}" class="text-gold">View all</a>
                                </div>
                                @forelse(($adminLatestUnread ?? collect()) as $notification)
                                    <a href="{{ route('admin.messages.show', $notification) }}" class="block border-b border-line px-4 py-3 text-sm hover:bg-paper-soft">
                                        <span class="font-medium text-charcoal">{{ $notification->full_name }}</span>
                                        <span class="block text-xs text-charcoal-soft">{{ $notification->company }} · {{ $notification->created_at?->diffForHumans() }}</span>
                                    </a>
                                @empty
                                    <p class="px-4 py-6 text-sm text-charcoal-soft">No unread messages.</p>
                                @endforelse
                            </div>
                        </div>
                    @endcan

                    <div class="hidden text-right text-xs sm:block">
                        <p class="font-medium text-charcoal">{{ auth()->user()->name }}</p>
                        <p class="text-charcoal-soft">{{ auth()->user()->role?->label() }}</p>
                    </div>
                    <a href="{{ route('admin.password.edit') }}" class="rounded-md border border-line px-3 py-2 text-xs">Password</a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="rounded-md bg-ink px-3 py-2 text-xs font-medium text-cream">Log out</button>
                    </form>
                </div>
            </header>

            <main class="px-4 py-6 sm:px-6 lg:px-8">
                @if(session('status'))
                    <div class="mb-5 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">{{ session('status') }}</div>
                @endif

                @if($errors->any())
                    <div class="mb-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                        <p class="font-medium">Please fix the following:</p>
                        <ul class="mt-2 list-disc space-y-1 pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
