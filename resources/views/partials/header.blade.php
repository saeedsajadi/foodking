@php
    $headerStartsScrolled = $headerStartsScrolled ?? false;
    $logo = $settings?->logoUrl();
    $siteName = $settings?->site_name ?? 'Food King';
    $resolveHref = fn (string $href): string => str_starts_with($href, '#') && ! request()->routeIs('home')
        ? route('home').$href
        : $href;
@endphp
<header data-section="header" data-site-header data-scrolled="{{ $headerStartsScrolled ? 'true' : 'false' }}" data-start-scrolled="{{ $headerStartsScrolled ? 'true' : 'false' }}" x-data="siteHeader" class="site-header fixed inset-x-0 top-0 z-50 border-b border-transparent transition-colors duration-500">
    <div class="mx-auto flex max-w-[110rem] items-center justify-between px-5 py-3 sm:px-8 md:py-4">
        <a href="{{ route('home') }}#top" class="group flex items-center gap-3" aria-label="{{ $siteName }} home">
            <span data-header-logo class="header-logo relative flex h-12 w-12 items-center justify-center md:h-14 md:w-14">
                @if($logo)
                    <img src="{{ $logo }}" alt="{{ $settings->logo_alt }}" width="112" height="112" class="h-full w-full object-contain drop-shadow-[0_1px_3px_rgba(40,10,10,0.3)]">
                @endif
            </span>
            <span data-header-wordmark class="header-wordmark font-display text-lg font-semibold tracking-[0.2em] text-cream">{{ strtoupper($siteName) }}</span>
        </a>

        <nav class="hidden items-center gap-9 md:flex" aria-label="Primary">
            @foreach($headerLinks as $link)
                <a href="{{ $resolveHref($link->href) }}" @if($link->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif class="site-nav-link group relative text-xs font-medium uppercase tracking-[0.2em] transition-colors">
                    {{ $link->label }}
                    <span class="absolute -bottom-1 left-0 h-px w-0 bg-gold transition-all duration-500 group-hover:w-full"></span>
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-3">
            @if($settings?->header_cta_label && $settings?->header_cta_href)
                <a href="{{ $resolveHref($settings->header_cta_href) }}" class="site-header-cta hidden rounded-full px-5 py-2 text-xs font-semibold uppercase tracking-[0.18em] transition-all duration-300 sm:inline-block">
                    {{ $settings->header_cta_label }}
                </a>
            @endif

            <button type="button" @click="toggle()" :aria-expanded="open" aria-controls="mobile-menu" :aria-label="open ? 'Close menu' : 'Open menu'" class="flex h-11 w-11 flex-col items-center justify-center gap-1.5 rounded-full border border-line md:hidden">
                <span class="menu-line h-px w-5 bg-charcoal transition-transform" :class="open ? 'rotate-45 translate-y-1.5' : ''"></span>
                <span class="menu-line h-px w-5 bg-charcoal transition-opacity" :class="open ? 'opacity-0' : ''"></span>
                <span class="menu-line h-px w-5 bg-charcoal transition-transform" :class="open ? '-rotate-45 -translate-y-1.5' : ''"></span>
            </button>
        </div>
    </div>

    <nav id="mobile-menu" x-show="open" x-cloak x-transition.opacity.duration.300ms class="border-t border-line bg-paper md:hidden" aria-label="Mobile">
        <div class="flex flex-col gap-1 px-5 py-4 sm:px-8">
            @foreach($headerLinks as $link)
                <a href="{{ $resolveHref($link->href) }}" @if($link->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif @click="close()" class="rounded-sm px-2 py-3 text-sm font-medium uppercase tracking-[0.16em] text-charcoal/80 transition-colors hover:text-charcoal">
                    {{ $link->label }}
                </a>
            @endforeach
            @if($settings?->header_cta_label && $settings?->header_cta_href)
                <a href="{{ $resolveHref($settings->header_cta_href) }}" @click="close()" class="mt-2 rounded-full bg-burgundy px-5 py-3 text-center text-xs font-semibold uppercase tracking-[0.18em] text-cream">
                    {{ $settings->header_cta_label }}
                </a>
            @endif
        </div>
    </nav>
</header>
